<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard ringkasan untuk admin.
     */
    public function adminDashboard()
    {
        $needVerifyCount = Order::where('status', Order::STATUS_WAITING_VERIFICATION)->count();
        $activeOrdersCount = Order::whereIn('status', [
            Order::STATUS_WAITING_SHIPPING_FEE,
            Order::STATUS_PROCESSING,
            Order::STATUS_SHIPPED,
        ])->count();
        $readyStockCount = Product::availableForSale()->sum('stock');
        $monthlyRevenue = Order::where('status', Order::STATUS_COMPLETED)
            ->whereYear('completed_at', Carbon::now()->year)
            ->whereMonth('completed_at', Carbon::now()->month)
            ->sum('total_price');

        // Aktivitas terkini dari tabel orders
        $recentOrders = Order::with('user')->orderByDesc('updated_at')->take(5)->get();

        // Tren 5 hari terakhir dari tabel orders (satu query grouped by date)
        $startDay = Carbon::now()->subDays(4)->startOfDay();
        $countsByDate = Order::select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', $startDay)
            ->groupBy('day')
            ->pluck('total', 'day');

        $dailyTrend = [];
        for ($offset = 4; $offset >= 0; $offset--) {
            $date = Carbon::now()->subDays($offset);
            $count = (int) ($countsByDate[$date->toDateString()] ?? 0);
            $dailyTrend[] = [
                'label' => $offset === 0 ? 'Hari Ini' : $date->locale('id')->isoFormat('ddd'),
                'count' => $count,
                'is_today' => $offset === 0,
            ];
        }

        return view('admin.dashboard', compact(
            'needVerifyCount',
            'activeOrdersCount',
            'readyStockCount',
            'monthlyRevenue',
            'recentOrders',
            'dailyTrend'
        ));
    }

    /**
     * Tampilkan halaman profil pengguna yang sedang login.
     */
    public function profile()
    {
        $user = Auth::user();
        $totalOrders = 0;
        $completedOrders = 0;
        $activeOrders = 0;
        $cancelledOrders = 0;

        if ($user->isBuyer()) {
            $user->load(['primaryAddress', 'addresses']);
            $byStatus = Order::where('user_id', $user->id)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $totalOrders     = (int) $byStatus->sum();
            $completedOrders = (int) ($byStatus[Order::STATUS_COMPLETED] ?? 0);
            $cancelledOrders = (int) ($byStatus[Order::STATUS_CANCELLED] ?? 0);
            $activeOrders    = collect([
                Order::STATUS_WAITING_PRICE_APPROVAL,
                Order::STATUS_WAITING_PAYMENT,
                Order::STATUS_WAITING_VERIFICATION,
                Order::STATUS_WAITING_SHIPPING_FEE,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
            ])->sum(fn ($status) => (int) ($byStatus[$status] ?? 0));
        }

        return view('buyer.profile', compact(
            'user',
            'totalOrders',
            'completedOrders',
            'activeOrders',
            'cancelledOrders'
        ));
    }

    /**
     * Tampilkan beranda ringkas untuk pembeli.
     */
    public function buyerDashboard()
    {
        $latestOrder = Order::with(['orderItems.product'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->first();

        return view('buyer.dashboard', compact('latestOrder'));
    }

    /**
     * Tampilkan halaman Aturan & Garansi toko untuk pembeli.
     */
    public function rules()
    {
        $setting = Setting::current();
        $payDeadlineMinutes = Order::PAY_DEADLINE_MINUTES;

        return view('buyer.rules', compact('setting', 'payDeadlineMinutes'));
    }

    /**
     * Tampilkan laporan penjualan dan performa toko untuk admin menggunakan Query Builder.
     */
    public function reports(Request $request)
    {
        $period = $request->get('period', 'all');
        $periodStart = match ($period) {
            'month' => Carbon::now()->startOfMonth(),
            '30days' => Carbon::now()->subDays(30)->startOfDay(),
            default => null,
        };
        $periodEnd = $period === 'month' ? Carbon::now()->endOfMonth() : null;

        $applyOrderPeriod = function ($query, $column) use ($periodStart, $periodEnd) {
            if ($periodStart && $periodEnd) {
                $query->whereBetween($column, [$periodStart, $periodEnd]);
            } elseif ($periodStart) {
                $query->where($column, '>=', $periodStart);
            }

            return $query;
        };

        $transactionDate = DB::raw("CASE WHEN orders.status = '" . Order::STATUS_COMPLETED . "' THEN orders.completed_at ELSE orders.created_at END");

        // Rekap penjualan periode aktif menggunakan Laravel Query Builder
        $summaryQuery = DB::table('orders');
        $applyOrderPeriod($summaryQuery, $transactionDate);

        $summaryRow = $summaryQuery
            ->selectRaw(
                'COUNT(*) as total_orders, ' .
                'COALESCE(SUM(CASE WHEN status = ? THEN total_price ELSE 0 END), 0) as completed_revenue, ' .
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed_count, ' .
                'SUM(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) as cancelled_count',
                [
                    Order::STATUS_COMPLETED,
                    Order::STATUS_COMPLETED,
                    Order::STATUS_CANCELLED,
                    Order::STATUS_PAYMENT_REJECTED,
                ]
            )
            ->first();

        $totalOrdersCount = (int) ($summaryRow->total_orders ?? 0);
        $completedRevenue = (int) ($summaryRow->completed_revenue ?? 0);
        $completedCount = (int) ($summaryRow->completed_count ?? 0);
        $cancelledCount = (int) ($summaryRow->cancelled_count ?? 0);
        $activeCount = max(0, $totalOrdersCount - $completedCount - $cancelledCount);

        // Hitung buah dari pesanan yang sudah selesai.
        $completedItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', Order::STATUS_COMPLETED);
        $applyOrderPeriod($completedItems, 'orders.completed_at');
        $totalSoldQty = (int) (clone $completedItems)->sum('order_items.quantity');

        $topProducts = $completedItems
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                DB::raw('COALESCE(categories.name, products.name) as product_name'),
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(CAST(order_items.quantity AS BIGINT) * order_items.price_at_purchase) as total_sales')
            )
            ->groupBy('categories.id')
            ->groupByRaw('COALESCE(categories.name, products.name)')
            ->orderByDesc('total_qty')
            ->orderByDesc('total_sales')
            ->orderBy('product_name')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $row->photo_url = (new Product(['name' => $row->product_name]))->photo_url;

                return $row;
            });

        // Riwayat transaksi berpaginasi
        $reportOrdersQuery = Order::with(['user', 'orderItems.product'])->orderByDesc($transactionDate)->orderByDesc('id');
        $applyOrderPeriod($reportOrdersQuery, $transactionDate);
        $reportOrders = $reportOrdersQuery->paginate(10)->withQueryString();

        return view('admin.reports', compact(
            'period',
            'completedRevenue',
            'completedCount',
            'totalOrdersCount',
            'activeCount',
            'cancelledCount',
            'totalSoldQty',
            'topProducts',
            'reportOrders'
        ));
    }

    /**
     * Tampilkan halaman pengaturan toko (QRIS, WhatsApp admin, garansi, ongkir).
     */
    public function settings()
    {
        $setting = Setting::firstOrCreate(['id' => 1], [
            'shipping_fee_deadline_days' => 2,
        ]);

        return view('admin.settings', compact('setting'));
    }

    /**
     * Simpan pembaruan pengaturan toko.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'admin_whatsapp' => ['nullable', 'string', 'max:25'],
            'warranty_text' => ['required', 'string', 'max:3000'],
            'shipping_rules_text' => ['required', 'string', 'max:3000'],
            'shipping_fee_deadline_days' => ['required', 'integer', 'min:1', 'max:30'],
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'warranty_text.required' => 'Teks syarat garansi wajib diisi.',
            'shipping_rules_text.required' => 'Teks aturan ongkir wajib diisi.',
            'shipping_fee_deadline_days.required' => 'Batas hari pelunasan ongkir wajib diisi.',
            'qris_image.image' => 'File QRIS harus berupa gambar (JPG, PNG, atau WebP).',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        $waNormalized = ! empty($validated['admin_whatsapp'])
            ? normalizePhoneNumber($validated['admin_whatsapp'])
            : null;

        $newPath = null;
        if ($request->hasFile('qris_image')) {
            $newPath = $request->file('qris_image')->store('qris', 'public');
            if ($newPath === false) {
                return back()->withInput()->withErrors(['qris_image' => 'Gambar QRIS gagal disimpan. Coba lagi.']);
            }
        }

        try {
            $oldPath = DB::transaction(function () use ($validated, $waNormalized, $newPath) {
                $setting = Setting::lockForUpdate()->firstOrCreate(['id' => 1]);
                $oldPath = $setting->qris_image_path;
                $setting->qris_image_path = $newPath ?? $oldPath;
                $setting->admin_whatsapp = $waNormalized;
                $setting->warranty_text = trim($validated['warranty_text']);
                $setting->shipping_rules_text = trim($validated['shipping_rules_text']);
                $setting->shipping_fee_deadline_days = (int) $validated['shipping_fee_deadline_days'];
                if (! $setting->save()) {
                    throw new \RuntimeException('Pengaturan toko gagal disimpan.');
                }

                return $oldPath;
            });
        } catch (\Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $exception;
        }

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('admin.settings')->with('success', 'Pengaturan toko berhasil diperbarui.');
    }
}

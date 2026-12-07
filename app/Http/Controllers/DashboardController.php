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
        $readyStockCount = Product::availableForSale()->where('type', Product::TYPE_READY)->sum('stock');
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

        $applyOrderPeriod = function ($query, string $column = 'created_at') use ($periodStart, $periodEnd) {
            if ($periodStart && $periodEnd) {
                $query->whereBetween($column, [$periodStart, $periodEnd]);
            } elseif ($periodStart) {
                $query->where($column, '>=', $periodStart);
            }

            return $query;
        };

        // Rekap penjualan periode aktif menggunakan Laravel Query Builder
        $summaryQuery = DB::table('orders');
        $applyOrderPeriod($summaryQuery, 'orders.created_at');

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

        // Total buah terjual (pesanan non-batal) menggunakan Query Builder
        $totalSoldQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereNotIn('orders.status', [Order::STATUS_CANCELLED, Order::STATUS_PAYMENT_REJECTED]);
        $applyOrderPeriod($totalSoldQuery, 'orders.created_at');
        $totalSoldQty = (int) $totalSoldQuery->sum('order_items.quantity');

        // Rekap produk terlaris menggunakan Query Builder (join + groupBy + SUM agregat)
        $topProductsQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereNotIn('orders.status', [Order::STATUS_CANCELLED, Order::STATUS_PAYMENT_REJECTED]);
        $applyOrderPeriod($topProductsQuery, 'orders.created_at');

        $topProducts = $topProductsQuery
            ->select(
                'products.id as product_id',
                'products.name as product_name',
                'products.est_weight_gram as product_weight',
                'products.type as product_type',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.quantity * order_items.price_at_purchase) as total_sales')
            )
            ->groupBy('products.id', 'products.name', 'products.est_weight_gram', 'products.type')
            ->orderByDesc('total_qty')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $row->photo_url = (new Product(['name' => $row->product_name]))->photo_url;

                return $row;
            });

        // Riwayat transaksi berpaginasi
        $reportOrdersQuery = Order::with(['user', 'orderItems.product'])->orderByDesc('created_at');
        $applyOrderPeriod($reportOrdersQuery, 'created_at');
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

        $setting = Setting::firstOrCreate(['id' => 1]);

        $waNormalized = ! empty($validated['admin_whatsapp'])
            ? normalizePhoneNumber($validated['admin_whatsapp'])
            : null;

        if ($request->hasFile('qris_image')) {
            if ($setting->qris_image_path && Storage::disk('public')->exists($setting->qris_image_path)) {
                Storage::disk('public')->delete($setting->qris_image_path);
            }
            $setting->qris_image_path = $request->file('qris_image')->store('qris', 'public');
        }

        $setting->admin_whatsapp = $waNormalized;
        $setting->warranty_text = trim($validated['warranty_text']);
        $setting->shipping_rules_text = trim($validated['shipping_rules_text']);
        $setting->shipping_fee_deadline_days = (int) $validated['shipping_fee_deadline_days'];
        $setting->save();

        return redirect()->route('admin.settings')->with('success', 'Pengaturan toko berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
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
        $readyStockCount = Product::where('type', Product::TYPE_READY)->where('is_active', true)->sum('stock');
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
     * Tampilkan laporan penjualan dan performa toko untuk admin.
     */
    public function reports(Request $request)
    {
        $period = $request->get('period', 'all');
        $baseQuery = Order::query();

        if ($period === 'month') {
            $baseQuery->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month);
        } elseif ($period === '30days') {
            $baseQuery->where('created_at', '>=', Carbon::now()->subDays(30)->startOfDay());
        }

        $completedQuery = (clone $baseQuery)->where('status', Order::STATUS_COMPLETED);
        $completedRevenue = (int) (clone $completedQuery)->sum('total_price');
        $completedCount = (clone $completedQuery)->count();
        $totalOrdersCount = (clone $baseQuery)->count();
        $cancelledCount = (clone $baseQuery)->whereIn('status', [Order::STATUS_CANCELLED, Order::STATUS_PAYMENT_REJECTED])->count();
        $activeCount = max(0, $totalOrdersCount - $completedCount - $cancelledCount);

        $topProducts = OrderItem::with('product')
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(quantity * price_at_purchase) as total_sales')
            )
            ->whereHas('order', function ($q) use ($period) {
                $q->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_PAYMENT_REJECTED]);
                if ($period === 'month') {
                    $q->whereYear('created_at', Carbon::now()->year)
                        ->whereMonth('created_at', Carbon::now()->month);
                } elseif ($period === '30days') {
                    $q->where('created_at', '>=', Carbon::now()->subDays(30)->startOfDay());
                }
            })
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $reportOrders = (clone $baseQuery)
            ->with(['user', 'orderItems.product'])
            ->orderByDesc('created_at')
            ->take(15)
            ->get();

        return view('admin.reports', compact(
            'period',
            'completedRevenue',
            'completedCount',
            'totalOrdersCount',
            'activeCount',
            'cancelledCount',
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

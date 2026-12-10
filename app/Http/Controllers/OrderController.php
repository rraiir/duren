<?php

namespace App\Http\Controllers;

use App\Models\BuyerAddress;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Tampilkan daftar pesanan masuk untuk admin.
     */
    public function index(Request $request)
    {
        $activeFilter = $request->get('filter', 'all');

        // Jika rute verifikasi bayar, otomatis set filter ke verify
        if ($request->is('admin/verifikasi-bayar*')) {
            $activeFilter = 'verify';
        }

        $query = Order::with(['user', 'orderItems.product']);

        // Pencarian kode atau nama pembeli
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereLike('code', '%' . $search . '%')
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->whereLike('name', '%' . $search . '%');
                    });
            });
        }

        // Filter tipe (ready / preorder)
        if ($request->filled('type') && in_array($request->type, Product::TYPES, true)) {
            $query->where('type', $request->type);
        }

        // Filter status
        $statusFilterMap = [
            'nego' => [Order::STATUS_WAITING_PRICE_APPROVAL],
            'verify' => [Order::STATUS_WAITING_VERIFICATION],
            'shipping' => [Order::STATUS_WAITING_SHIPPING_FEE],
            'process' => [Order::STATUS_PROCESSING],
            'sent' => [Order::STATUS_SHIPPED],
            'done' => [Order::STATUS_COMPLETED],
            'cancel' => [Order::STATUS_CANCELLED, Order::STATUS_PAYMENT_REJECTED],
        ];

        if (isset($statusFilterMap[$activeFilter])) {
            $query->whereIn('status', $statusFilterMap[$activeFilter]);
        }

        $orders = $query->orderByDesc('created_at')->get();

        // Hitung badge counter dengan satu query terkelompok
        $byStatus = Order::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [
            'all' => (int) $byStatus->sum(),
            'nego' => (int) ($byStatus[Order::STATUS_WAITING_PRICE_APPROVAL] ?? 0),
            'verify' => (int) ($byStatus[Order::STATUS_WAITING_VERIFICATION] ?? 0),
            'shipping' => (int) ($byStatus[Order::STATUS_WAITING_SHIPPING_FEE] ?? 0),
            'process' => (int) ($byStatus[Order::STATUS_PROCESSING] ?? 0),
            'sent' => (int) ($byStatus[Order::STATUS_SHIPPED] ?? 0),
            'done' => (int) ($byStatus[Order::STATUS_COMPLETED] ?? 0),
            'cancel' => (int) (($byStatus[Order::STATUS_CANCELLED] ?? 0) + ($byStatus[Order::STATUS_PAYMENT_REJECTED] ?? 0)),
        ];

        return view('admin.orders', compact('orders', 'activeFilter', 'counts'));
    }

    /**
     * Tampilkan detail pesanan admin.
     */
    public function show($code)
    {
        $order = Order::with(['user', 'orderItems.product'])->where('code', $code)->firstOrFail();

        return view('admin.order-detail', compact('order'));
    }

    /**
     * Verifikasi bukti transfer oleh admin.
     */
    public function verify(Request $request, $code)
    {
        return DB::transaction(function () use ($request, $code) {
            $order = Order::where('code', $code)->lockForUpdate()->firstOrFail();

            if ($order->status !== Order::STATUS_WAITING_VERIFICATION) {
                return back()->with('error', 'Hanya pesanan berstatus Menunggu Verifikasi yang dapat diproses.');
            }

            $action = $request->input('action'); // 'accept' atau 'reject'

            if ($action === 'accept') {
                $order->status = Order::STATUS_WAITING_SHIPPING_FEE;
                $order->verified_at = Carbon::now();
                $order->reject_reason = null;
                $order->save();

                return redirect()->route('admin.orders.show', $code)
                    ->with('success', 'Pembayaran durian sudah dicek. Pesanan menunggu ongkir.');
            }

            if ($action === 'reject') {
                $request->validate([
                    'reject_reason' => ['required', 'string', 'max:255'],
                ], [
                    'reject_reason.required' => 'Alasan penolakan bukti bayar wajib diisi.',
                ]);

                $order->status = Order::STATUS_PAYMENT_REJECTED;
                $order->reject_reason = trim($request->reject_reason);
                if ($order->proof_upload_count < Order::MAX_PROOF_UPLOADS) {
                    $order->pay_deadline = now()->addMinutes(Order::PAY_DEADLINE_MINUTES);
                }
                $order->save();

                return redirect()->route('admin.orders.show', $code)
                    ->with('success', 'Bukti bayar telah ditolak dengan alasan: ' . $order->reject_reason);
            }

            return back();
        });
    }

    /**
     * Tandai ongkos kirim telah dilunasi pembeli via WhatsApp.
     */
    public function confirmShippingFee($code)
    {
        return DB::transaction(function () use ($code) {
            $order = Order::where('code', $code)->lockForUpdate()->firstOrFail();

            if ($order->status !== Order::STATUS_WAITING_SHIPPING_FEE) {
                return back()->with('error', 'Pesanan tidak berada pada tahap menunggu pelunasan ongkir.');
            }

            $order->shipping_fee_paid_at = Carbon::now();
            $order->status = Order::STATUS_PROCESSING;
            $order->save();

            return redirect()->route('admin.orders.show', $code)
                ->with('success', 'Ongkos kirim dikonfirmasi lunas. Pesanan kini Diproses dan siap dikirim.');
        });
    }

    /**
     * Perbarui data pengiriman (kurir & nomor resi).
     */
    public function updateShipping(Request $request, $code)
    {
        return DB::transaction(function () use ($request, $code) {
            $order = Order::where('code', $code)->lockForUpdate()->firstOrFail();

            if (! in_array($order->status, [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED], true)) {
                return back()->with('error', 'Pesanan belum siap untuk pengisian kurir & resi.');
            }

            $validated = $request->validate([
                'courier_name' => ['required', 'string', 'max:50'],
                'tracking_number' => ['required', 'string', 'max:50'],
            ], [
                'courier_name.required' => 'Nama kurir wajib diisi.',
                'tracking_number.required' => 'Nomor resi pengiriman wajib diisi.',
            ]);

            $order->courier_name = trim($validated['courier_name']);
            $order->tracking_number = trim($validated['tracking_number']);
            $order->status = Order::STATUS_SHIPPED;
            $order->save();

            return redirect()->route('admin.orders.show', $code)
                ->with('success', 'Informasi pengiriman berhasil diperbarui. Status pesanan kini Dikirim.');
        });
    }

    /**
     * Batalkan pesanan oleh admin dan kembalikan stok durian ready stock.
     */
    public function cancelOrder(Request $request, $code)
    {
        $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $cancelled = DB::transaction(function () use ($request, $code) {
            $order = Order::with('orderItems.product')->where('code', $code)->lockForUpdate()->firstOrFail();

            if (in_array($order->status, [Order::STATUS_SHIPPED, Order::STATUS_COMPLETED, Order::STATUS_CANCELLED], true)) {
                return false;
            }

            $this->restoreReadyStock($order);
            $order->status = Order::STATUS_CANCELLED;
            $order->cancel_reason = trim((string) $request->input('cancel_reason', '')) ?: 'Pesanan dibatalkan oleh Admin.';
            $order->save();

            return true;
        });

        if (! $cancelled) {
            return back()->with('error', 'Pesanan sudah dikirim, selesai, atau sebelumnya sudah dibatalkan.');
        }

        return redirect()->route('admin.orders.show', $code)
            ->with('success', 'Pesanan dibatalkan. Buah kembali ke stok.');
    }

    /**
     * Setujui tawaran negosiasi harga pembeli oleh admin.
     */
    public function approveNegotiation(Request $request, $code)
    {
        $approvedOrder = DB::transaction(function () use ($code) {
            $order = Order::where('code', $code)->lockForUpdate()->firstOrFail();

            if ($order->status !== Order::STATUS_WAITING_PRICE_APPROVAL || $order->negotiation_status !== Order::NEGO_PENDING) {
                return null;
            }

            $order->total_price = $order->proposed_price ?? $order->total_price;
            $order->negotiation_status = Order::NEGO_APPROVED;
            $order->status = Order::STATUS_WAITING_PAYMENT;
            $order->pay_deadline = Carbon::now()->addMinutes(Order::PAY_DEADLINE_MINUTES);
            $order->save();

            return $order;
        });

        if (! $approvedOrder) {
            return back()->with('error', 'Pesanan tidak dalam status pengajuan negosiasi.');
        }

        return back()->with('success', "Tawaran harga pesanan {$approvedOrder->code} disetujui sebesar " . numberToRupiah($approvedOrder->total_price) . '. Pembeli kini dapat membayar via QRIS.');
    }

    /**
     * Tolak tawaran negosiasi harga pembeli oleh admin dan kembalikan stok ready.
     */
    public function rejectNegotiation(Request $request, $code)
    {
        $rejectedOrder = DB::transaction(function () use ($request, $code) {
            $order = Order::with('orderItems.product')->where('code', $code)->lockForUpdate()->firstOrFail();

            if ($order->status !== Order::STATUS_WAITING_PRICE_APPROVAL || $order->negotiation_status !== Order::NEGO_PENDING) {
                return null;
            }

            $this->restoreReadyStock($order);
            $order->negotiation_status = Order::NEGO_REJECTED;
            $order->status = Order::STATUS_CANCELLED;
            $order->cancel_reason = trim((string) $request->input('reason', '')) ?: 'Tawaran harga belum dapat disetujui oleh toko.';
            $order->save();

            return $order;
        });

        if (! $rejectedOrder) {
            return back()->with('error', 'Pesanan tidak dalam status pengajuan negosiasi.');
        }

        return back()->with('info', "Tawaran harga pesanan {$rejectedOrder->code} ditolak dan stok produk telah dikembalikan.");
    }

    /**
     * Tampilkan halaman keranjang belanja pembeli.
     */
    public function cart()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        $unavailableCartItems = $cartItems->filter(fn ($item) => ! $item->product
            || ! $item->product->isReady()
            || ! $item->product->is_active
            || ! $item->product->is_weight_confirmed
            || $item->product->stock <= 0
            || $item->quantity > $item->product->stock);
        $availableCartItems = $cartItems->reject(fn ($item) => $unavailableCartItems->contains('id', $item->id));
        $subtotal = $availableCartItems->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('buyer.cart', compact('cartItems', 'availableCartItems', 'unavailableCartItems', 'subtotal'));
    }

    /**
     * Tambahkan durian ke keranjang belanja pembeli.
     */
    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::availableForSale()->findOrFail($validated['product_id']);
        $qtyToAdd = (int) ($validated['quantity'] ?? 1);

        $existing = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($existing ? $existing->quantity : 0) + $qtyToAdd;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok {$product->name} ({$product->formatted_weight}) hanya tersisa {$product->stock} buah.");
        }

        CartItem::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $product->id],
            ['quantity' => $newQty]
        );

        return back()->with('success', "{$product->name} ({$product->formatted_weight}) ditambahkan ke keranjang.");
    }

    /**
     * Perbarui jumlah item pada keranjang pembeli.
     */
    public function updateCart(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $item = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $qty = (int) $validated['quantity'];
        if ($qty === 0) {
            $item->delete();
            return redirect()->route('buyer.cart')->with('info', 'Item dihapus dari keranjang.');
        }

        if ($item->product && $item->product->isReady() && $qty > $item->product->stock) {
            return redirect()->route('buyer.cart')->with('error', "Stok {$item->product->name} tersisa {$item->product->stock} buah.");
        }

        $item->quantity = $qty;
        $item->save();

        return redirect()->route('buyer.cart')->with('success', 'Jumlah keranjang diperbarui.');
    }

    /**
     * Hapus satu item dari keranjang pembeli.
     */
    public function removeCart($id)
    {
        $item = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $item->delete();

        return redirect()->route('buyer.cart')->with('info', 'Durian dihapus dari keranjang.');
    }

    /**
     * Tampilkan halaman checkout pembeli dengan dukungan multi-alamat, keranjang, dan negosiasi.
     */
    public function showCheckout(Request $request)
    {
        $user = Auth::user();
        $addresses = $user->addresses()->orderByDesc('is_primary')->orderBy('id')->get();
        $primaryAddress = $addresses->firstWhere('is_primary', true) ?? $addresses->first();

        if ($request->filled('product_id')) {
            $product = Product::availableForSale()->find($request->input('product_id'));
            if (! $product || $product->stock <= 0) {
                return redirect()->route('buyer.catalog')->with('error', 'Durian tidak ditemukan, sudah terjual, atau sedang tidak tersedia.');
            }

            $quantity = max(1, (int) $request->input('quantity', 1));
            $proposedUnitPrice = (int) $request->input('proposed_price', $product->price);
            $isNegotiated = $request->boolean('is_negotiated', false) && $proposedUnitPrice > 0 && $proposedUnitPrice < $product->price;
            $fromCart = false;
            $unitPrice = $isNegotiated ? $proposedUnitPrice : $product->price;

            $checkoutItems = collect([
                (object) ['product' => $product, 'quantity' => $quantity, 'unit_price' => $unitPrice],
            ]);
            $subtotal = $unitPrice * $quantity;
        } else {
            $cartItems = CartItem::with('product')
                ->where('user_id', $user->id)
                ->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('buyer.cart')->with('info', 'Keranjang belanja Anda masih kosong. Pilih durian terlebih dahulu.');
            }

            $unavailableCartItems = $cartItems->filter(fn ($item) => ! $item->product
                || ! $item->product->isReady()
                || ! $item->product->is_active
                || ! $item->product->is_weight_confirmed
                || $item->product->stock <= 0
                || $item->quantity > $item->product->stock);

            if ($unavailableCartItems->isNotEmpty()) {
                $fruitNames = $unavailableCartItems
                    ->map(fn ($item) => $item->product?->name ?? 'Durian')
                    ->unique()
                    ->join(', ');

                return redirect()->route('buyer.cart')->with('error', "{$fruitNames} sudah tidak tersedia atau stoknya habis. Hapus dari keranjang atau pilih buah lain dari katalog.");
            }

            $fromCart = true;
            $checkoutItems = $cartItems->map(fn ($ci) => (object) [
                'product' => $ci->product,
                'quantity' => $ci->quantity,
                'unit_price' => $ci->product->price,
            ]);
            $product = $checkoutItems->first()->product;
            $quantity = (int) $checkoutItems->sum('quantity');
            $proposedUnitPrice = $product->price;
            $isNegotiated = false;
            $subtotal = (int) $checkoutItems->sum(fn ($it) => $it->unit_price * $it->quantity);
        }

        return view('buyer.checkout', compact(
            'user',
            'addresses',
            'primaryAddress',
            'product',
            'quantity',
            'proposedUnitPrice',
            'isNegotiated',
            'fromCart',
            'checkoutItems',
            'subtotal'
        ));
    }

    /**
     * Simpan pesanan dan kurangi stok dalam satu transaksi.
     */
    public function processCheckout(Request $request)
    {
        $user = Auth::user();
        $fromCart = $request->boolean('from_cart', false);

        $rules = [
            'address_choice' => ['required', 'in:primary,saved,new'],
            'saved_address_id' => ['required_if:address_choice,saved', 'nullable', 'integer'],
            'terms' => ['accepted'],
            'proposed_price' => ['nullable', 'integer', 'min:1'],
            'negotiation_note' => ['nullable', 'string', 'max:255'],
        ];

        if (! $fromCart) {
            $rules['product_id'] = ['required', 'integer', 'exists:products,id'];
            $rules['quantity'] = ['required', 'integer', 'min:1', 'max:99'];
        }

        if ($request->input('address_choice') === 'new') {
            $rules['new_label'] = ['nullable', 'string', 'max:50'];
            $rules['new_recipient_name'] = ['required', 'string', 'max:100'];
            $rules['new_phone'] = ['required', 'string', 'regex:/^(08|628|\+628)[0-9]{8,13}$/'];
            $rules['new_address_line'] = ['required', 'string', 'max:500'];
        }

        $request->validate($rules, [
            'terms.accepted' => 'Anda harus menyetujui Aturan & Garansi toko untuk melanjutkan.',
            'new_recipient_name.required' => 'Nama penerima alamat baru wajib diisi.',
            'new_label.max' => 'Label alamat maksimal 50 karakter.',
            'new_phone.regex' => 'Masukkan nomor WhatsApp penerima yang valid.',
            'saved_address_id.required_if' => 'Pilih alamat tersimpan.',
            'new_phone.required' => 'Nomor WhatsApp penerima wajib diisi.',
            'new_address_line.required' => 'Alamat lengkap tujuan wajib diisi.',
        ]);

        try {
            $result = DB::transaction(function () use ($request, $user, $fromCart) {
                $lineSpecs = [];

                if ($fromCart) {
                    $cartRows = CartItem::where('user_id', $user->id)->lockForUpdate()->get();
                    foreach ($cartRows as $row) {
                        $lineSpecs[] = ['product_id' => $row->product_id, 'quantity' => $row->quantity];
                    }
                    if (empty($lineSpecs)) {
                        throw new \DomainException('Keranjang belanja Anda kosong atau sudah diproses.');
                    }
                } else {
                    $lineSpecs[] = [
                        'product_id' => (int) $request->input('product_id'),
                        'quantity' => (int) $request->input('quantity'),
                    ];
                }

                $productIds = array_values(array_unique(array_column($lineSpecs, 'product_id')));
                $products = Product::availableForSale()
                    ->whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($lineSpecs as $spec) {
                    $product = $products->get($spec['product_id']);
                    if (! $product) {
                        throw new \DomainException('Salah satu produk sudah tidak aktif atau tidak tersedia.');
                    }
                    if ($product->stock < $spec['quantity']) {
                        throw new \DomainException("Stok durian {$product->name} ({$product->formatted_weight}) tidak mencukupi (sisa {$product->stock}).");
                    }
                }

                $shippingText = $this->resolveShippingAddress($user, $request);

                // Tawaran hanya berlaku untuk pembelian langsung satu buah.
                $isNego = false;
                $proposedUnitPrice = null;
                $totalPrice = 0;

                if (! $fromCart && count($lineSpecs) === 1) {
                    $singleProduct = $products->get($lineSpecs[0]['product_id']);
                    $qty = $lineSpecs[0]['quantity'];
                    $rawProposed = (int) $request->input('proposed_price', $singleProduct->price);

                    if ($request->boolean('is_negotiated') && $rawProposed < $singleProduct->price) {
                        if ($rawProposed < $singleProduct->min_negotiation_price) {
                            throw new \DomainException('Tawaran harga terlalu rendah. Batas minimal tawar adalah ' . numberToRupiah($singleProduct->min_negotiation_price) . ' per buah.');
                        }
                        $isNego = true;
                        $proposedUnitPrice = $rawProposed;
                        $totalPrice = $proposedUnitPrice * $qty;
                    } else {
                        $totalPrice = $singleProduct->price * $qty;
                    }
                } else {
                    foreach ($lineSpecs as $spec) {
                        $totalPrice += $products->get($spec['product_id'])->price * $spec['quantity'];
                    }
                }

                $orderStatus = $isNego ? Order::STATUS_WAITING_PRICE_APPROVAL : Order::STATUS_WAITING_PAYMENT;
                $negoStatus = $isNego ? Order::NEGO_PENDING : Order::NEGO_NONE;
                $payDeadline = $isNego ? null : Carbon::now()->addMinutes(Order::PAY_DEADLINE_MINUTES);
                $order = Order::create([
                    'code' => bin2hex(random_bytes(10)),
                    'user_id' => $user->id,
                    'status' => $orderStatus,
                    'type' => Product::TYPE_READY,
                    'total_price' => $totalPrice,
                    'proposed_price' => $isNego ? $totalPrice : null,
                    'negotiation_status' => $negoStatus,
                    'negotiation_note' => $isNego ? trim((string) $request->input('negotiation_note', '')) : null,
                    'shipping_address' => $shippingText,
                    'checkout_at' => Carbon::now(),
                    'pay_deadline' => $payDeadline,
                    'terms_accepted_at' => Carbon::now(),
                ]);

                $order->code = $this->generateOrderCode($order->id);
                $order->save();

                foreach ($lineSpecs as $spec) {
                    $product = $products->get($spec['product_id']);
                    $unitPrice = $isNego ? $proposedUnitPrice : $product->price;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $spec['quantity'],
                        'price_at_purchase' => $unitPrice,
                    ]);

                    $product->decrement('stock', $spec['quantity']);
                }

                if ($fromCart) {
                    CartItem::where('user_id', $user->id)->delete();
                }

                return ['code' => $order->code, 'is_nego' => $isNego];
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($result['is_nego']) {
            return redirect()->route('buyer.orders.show', $result['code'])
                ->with('success', 'Tawaran harga Anda berhasil diajukan ke Admin. Mohon menunggu persetujuan.');
        }

        return redirect()->route('buyer.payment', $result['code'])
            ->with('success', 'Pesanan berhasil dibuat. Silakan transfer dan unggah bukti QRIS.');
    }

    /**
     * Tampilkan halaman pembayaran QRIS pembeli untuk pesanan tertentu.
     */
    public function showPayment($code = null)
    {
        $userId = Auth::id();
        $baseQuery = Order::with(['orderItems.product'])->where('user_id', $userId);

        if ($code) {
            $order = (clone $baseQuery)->where('code', $code)->firstOrFail();
        } else {
            $order = (clone $baseQuery)
                ->whereIn('status', [Order::STATUS_WAITING_PAYMENT, Order::STATUS_PAYMENT_REJECTED])
                ->orderByDesc('created_at')
                ->first()
                ?? (clone $baseQuery)->orderByDesc('created_at')->first();
        }

        if (! $order) {
            return redirect()->route('buyer.catalog')->with('info', 'Belum ada pesanan yang perlu dibayar.');
        }

        $setting = Setting::current();

        return view('buyer.payment', [
            'order' => $order,
            'code' => $order->code,
            'setting' => $setting,
        ]);
    }

    public function showProof(Request $request, string $code)
    {
        $order = Order::where('code', $code)->firstOrFail();
        $user = $request->user();
        abort_unless($user->is_active && ($user->isAdmin() || ($user->isBuyer() && $order->user_id === $user->id)), 404);

        $disk = Storage::disk('local');
        abort_unless($order->proof_path && $disk->exists($order->proof_path), 404);

        return $disk->response($order->proof_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => 'sandbox',
        ]);
    }

    public function uploadProof(Request $request, string $code)
    {
        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'proof.required' => 'Pilih file bukti pembayaran.',
            'proof.mimes' => 'Gunakan file JPG, PNG, WebP, atau PDF.',
            'proof.max' => 'Ukuran file bukti maksimal 2 MB.',
        ]);

        $newPath = null;
        try {
            $oldPath = DB::transaction(function () use ($request, $code, &$newPath) {
                $order = Order::where('code', $code)->where('user_id', Auth::id())->lockForUpdate()->firstOrFail();

                if (! in_array($order->status, [Order::STATUS_WAITING_PAYMENT, Order::STATUS_PAYMENT_REJECTED], true)) {
                    throw new \DomainException('Pesanan ini tidak sedang menunggu bukti bayar.');
                }

                if ($order->pay_deadline?->isPast()) {
                    throw new \DomainException('Batas waktu unggah sudah lewat. Jika sudah bayar, hubungi admin.');
                }

                if ($order->proof_upload_count >= Order::MAX_PROOF_UPLOADS) {
                    throw new \DomainException('Bukti sudah diunggah dua kali. Hubungi admin untuk bantuan.');
                }

                $newPath = $request->file('proof')->store('proofs', 'local');
                if (! $newPath) {
                    throw new \DomainException('Bukti bayar gagal disimpan. Coba lagi.');
                }

                $oldPath = $order->proof_path;
                $order->proof_path = $newPath;
                $order->proof_upload_count++;
                $order->status = Order::STATUS_WAITING_VERIFICATION;
                $order->reject_reason = null;
                $order->save();

                return $oldPath;
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }

            throw $e;
        }

        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()->route('buyer.orders.show', $code)
            ->with('success', 'Bukti bayar sudah dikirim. Admin akan mengeceknya.');
    }

    /**
     * Konfirmasi pesanan telah diterima oleh pembeli.
     */
    public function completeOrder($code)
    {
        $order = Order::where('code', $code)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->status !== Order::STATUS_SHIPPED) {
            return back()->with('error', 'Hanya pesanan yang sedang dikirim yang dapat dikonfirmasi diterima.');
        }

        $order->status = Order::STATUS_COMPLETED;
        $order->completed_at = Carbon::now();
        $order->save();

        return redirect()->route('buyer.orders.show', $order->code)
            ->with('success', 'Pesanan selesai! Silakan berikan ulasan buah durian di bawah.');
    }

    /**
     * Simpan ulasan buah oleh pembeli untuk pesanan yang sudah selesai.
     */
    public function storeReview(Request $request, $code)
    {
        return DB::transaction(function () use ($request, $code) {
            $user = Auth::user();
            $order = Order::with('orderItems')->where('code', $code)->where('user_id', $user->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== Order::STATUS_COMPLETED) {
                return back()->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
            }

            if ($order->review()->exists()) {
                return back()->with('info', 'Anda sudah memberikan ulasan untuk pesanan ini.');
            }

            $validated = $request->validate([
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
                'comment' => ['required', 'string', 'min:5', 'max:500'],
            ], [
                'rating.required' => 'Bintang rating wajib dipilih (1-5).',
                'comment.required' => 'Tulis ulasan rasa dan kualitas buah durian.',
                'comment.min' => 'Ulasan minimal 5 karakter.',
            ]);

            $firstItem = $order->orderItems->first();
            if (! $firstItem) {
                return back()->with('error', 'Item durian untuk pesanan ini tidak ditemukan.');
            }

            Review::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'product_id' => $firstItem->product_id,
                'rating' => $validated['rating'],
                'comment' => trim($validated['comment']),
            ]);

            return back()->with('success', 'Terima kasih atas ulasan buah Anda! Ulasan Anda kini tampil di toko.');
        });
    }

    /**
     * Tampilkan riwayat pesanan milik pembeli yang sedang login.
     */
    public function buyerOrders(Request $request)
    {
        $user = Auth::user();
        $orders = Order::with(['orderItems.product', 'review'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('buyer.orders', compact('orders'));
    }

    /**
     * Tampilkan detail pesanan milik pembeli.
     */
    public function buyerOrderDetail($code)
    {
        $user = Auth::user();
        $order = Order::with(['orderItems.product', 'review', 'user'])
            ->where('code', $code)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('buyer.order-detail', [
            'code' => $code,
            'order' => $order,
        ]);
    }

    /**
     * Ambil alamat pengiriman yang dipilih pembeli.
     */
    private function resolveShippingAddress($user, Request $request): string
    {
        if ($request->address_choice === 'new') {
            $isFirst = $user->addresses()->count() === 0;
            $newAddr = BuyerAddress::create([
                'user_id' => $user->id,
                'label' => $request->input('new_label') ?? 'Alamat Tambahan',
                'recipient_name' => trim((string) $request->new_recipient_name),
                'phone' => normalizePhoneNumber((string) $request->new_phone),
                'address_line' => trim((string) $request->new_address_line),
                'is_primary' => $isFirst || $request->boolean('set_primary'),
            ]);

            if ($newAddr->is_primary && ! $isFirst) {
                $user->addresses()->where('id', '!=', $newAddr->id)->update(['is_primary' => false]);
            }

            $address = $newAddr;
        } elseif ($request->address_choice === 'saved') {
            $address = $user->addresses()->find($request->saved_address_id);
        } else {
            $address = $user->primaryAddress ?? $user->addresses()->oldest('id')->first();
        }

        if (! $address || blank($address->recipient_name) || blank($address->phone) || blank($address->address_line)) {
            throw new \DomainException('Pilih alamat yang valid atau masukkan alamat baru.');
        }

        return "{$address->recipient_name} ({$address->phone}) - {$address->address_line}";
    }

    private function generateOrderCode(int $orderId): string
    {
        $number = str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);
        $code = 'DRN-' . $number;

        // Kode lama bisa memakai angka yang berbeda dari ID pesanan.
        return Order::where('code', $code)->exists() ? 'DRN-N' . $number : $code;
    }

    /**
     * Kembalikan stok produk ready stock saat pesanan dibatalkan.
     */
    private function restoreReadyStock(Order $order): void
    {
        foreach ($order->orderItems as $item) {
            if ($item->product && $item->product->isReady()) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }
        }
    }
}

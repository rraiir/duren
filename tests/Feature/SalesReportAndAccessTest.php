<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SalesReportAndAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => Role::ADMIN], ['label' => 'Administrator']);

        return User::create([
            'name' => 'Admin DuREN',
            'phone' => '62881081111833',
            'password' => Hash::make('rahasia123'),
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }

    private function createBuyer(string $phone = '6281234567890'): User
    {
        $role = Role::firstOrCreate(['name' => Role::BUYER], ['label' => 'Pembeli']);

        return User::create([
            'name' => 'Pembeli Uji',
            'phone' => $phone,
            'password' => Hash::make('pembeli123'),
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }

    public function test_guest_can_view_landing_and_published_articles_only(): void
    {
        $category = Category::create([
            'name' => 'Durian Premium Malaysia',
            'slug' => 'durian-premium-malaysia',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Musang King Pilihan',
            'size' => 'M',
            'est_weight_gram' => 1800,
            'price' => 420000,
            'stock' => 5,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);

        $published = Article::create([
            'title' => 'Tips Memilih Durian Matang',
            'summary' => 'Ringkasan tips memilih durian.',
            'body' => 'Konten edukasi durian matang.',
            'is_published' => true,
            'published_at' => Carbon::now()->subDay(),
        ]);

        $draft = Article::create([
            'title' => 'Draft Rahasia Internal',
            'summary' => 'Belum terbit.',
            'body' => 'Tidak boleh tampil ke publik.',
            'is_published' => false,
            'published_at' => null,
        ]);

        $landing = $this->get('/');
        $landing->assertStatus(200);
        $landing->assertSee('Musang King Pilihan');
        $landing->assertSee('Tips Memilih Durian Matang');
        $landing->assertDontSee('Draft Rahasia Internal');

        $articlesPage = $this->get('/artikel');
        $articlesPage->assertStatus(200);
        $articlesPage->assertSee('Tips Memilih Durian Matang');
        $articlesPage->assertDontSee('Draft Rahasia Internal');

        $this->get('/artikel/' . $published->id)->assertStatus(200)->assertSee('Tips Memilih Durian Matang');
        $this->get('/artikel/' . $draft->id)->assertStatus(404);
    }

    public function test_role_based_access_control_returns_403_across_admin_and_buyer_routes(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createBuyer();

        // Pembeli mencoba mengakses rute Admin -> 403
        $this->actingAs($buyer)->get('/admin')->assertStatus(403);
        $this->actingAs($buyer)->get(route('admin.durian.index'))->assertStatus(403);
        $this->actingAs($buyer)->get(route('admin.articles.index'))->assertStatus(403);
        $this->actingAs($buyer)->get(route('admin.reports'))->assertStatus(403);

        // Admin mencoba mengakses rute Pembeli -> 403
        $this->actingAs($admin)->get(route('buyer.catalog'))->assertStatus(403);
        $this->actingAs($admin)->get(route('buyer.cart'))->assertStatus(403);
        $this->actingAs($admin)->get(route('buyer.orders'))->assertStatus(403);
    }

    public function test_login_handles_admin_redirect_and_rejects_invalid_or_inactive_accounts(): void
    {
        $admin = $this->createAdmin();

        $roleBuyer = Role::firstOrCreate(['name' => Role::BUYER], ['label' => 'Pembeli']);
        $inactiveBuyer = User::create([
            'name' => 'Akun Nonaktif',
            'phone' => '6289998887776',
            'password' => Hash::make('rahasia123'),
            'role_id' => $roleBuyer->id,
            'is_active' => false,
        ]);

        // Login admin berhasil & diarahkan ke /admin
        $this->post('/login', [
            'phone' => '0881081111833',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect(route('login'));

        // Password salah ditolak
        $this->post('/login', [
            'phone' => '0881081111833',
            'password' => 'salah-banget',
        ])->assertSessionHasErrors('phone');
        $this->assertGuest();

        // Akun nonaktif ditolak
        $this->post('/login', [
            'phone' => $inactiveBuyer->phone,
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_admin_reports_uses_query_builder_for_sales_summary_top_products_and_periods(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createBuyer();
        $category = Category::create(['name' => 'Durian Montong', 'slug' => 'durian-montong']);

        $montong = Product::create([
            'category_id' => $category->id,
            'name' => 'Montong Parigi',
            'size' => 'L',
            'est_weight_gram' => 3200,
            'price' => 250000,
            'stock' => 20,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);
        $secondMontong = $montong->replicate()->fill(['est_weight_gram' => 2900]);
        $secondMontong->save();

        $musang = Product::create([
            'category_id' => Category::create(['name' => 'Musang King', 'slug' => 'musang-king'])->id,
            'name' => 'Musang King',
            'size' => 'M',
            'est_weight_gram' => 1800,
            'price' => 420000,
            'stock' => 15,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);

        $now = Carbon::parse('2026-12-08 12:00:00');
        $this->travelTo($now);

        // Dibuat bulan lalu, tetapi selesai bulan ini.
        $completedOrder = Order::create([
            'code' => 'DRN-REP-001',
            'user_id' => $buyer->id,
            'status' => Order::STATUS_COMPLETED,
            'type' => Product::TYPE_READY,
            'total_price' => 500000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Surabaya',
            'checkout_at' => $now,
            'terms_accepted_at' => $now,
            'completed_at' => $now,
        ]);
        $completedOrder->created_at = $now->copy()->subDays(45);
        $completedOrder->save();
        foreach ([$montong, $secondMontong] as $fruit) {
            OrderItem::create([
                'order_id' => $completedOrder->id,
                'product_id' => $fruit->id,
                'quantity' => 1,
                'price_at_purchase' => 250000,
            ]);
        }

        // 2. Pesanan aktif bulan ini (1x Musang King = 420.000)
        $activeOrder = Order::create([
            'code' => 'DRN-REP-002',
            'user_id' => $buyer->id,
            'status' => Order::STATUS_PROCESSING,
            'type' => Product::TYPE_READY,
            'total_price' => 420000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Surabaya',
            'checkout_at' => $now,
            'terms_accepted_at' => $now,
        ]);
        OrderItem::create([
            'order_id' => $activeOrder->id,
            'product_id' => $musang->id,
            'quantity' => 1,
            'price_at_purchase' => 420000,
        ]);

        // 3. Pesanan dibatalkan (5x Musang King) -> tidak boleh masuk omzet / buah terjual / terlaris
        $cancelledOrder = Order::create([
            'code' => 'DRN-REP-003',
            'user_id' => $buyer->id,
            'status' => Order::STATUS_CANCELLED,
            'type' => Product::TYPE_READY,
            'total_price' => 2100000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Surabaya',
            'checkout_at' => $now,
            'terms_accepted_at' => $now,
        ]);
        OrderItem::create([
            'order_id' => $cancelledOrder->id,
            'product_id' => $musang->id,
            'quantity' => 5,
            'price_at_purchase' => 420000,
        ]);

        // 4. Pesanan lama (45 hari lalu) -> tampil di 'all', tidak tampil di '30days' atau 'month'
        $oldOrder = new Order([
            'code' => 'DRN-REP-OLD',
            'user_id' => $buyer->id,
            'status' => Order::STATUS_COMPLETED,
            'type' => Product::TYPE_READY,
            'total_price' => 250000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Sidoarjo',
            'checkout_at' => $now->copy()->subDays(45),
            'terms_accepted_at' => $now->copy()->subDays(45),
            'completed_at' => $now->copy()->subDays(45),
        ]);
        $oldOrder->created_at = $now->copy()->subDays(45);
        $oldOrder->updated_at = $now->copy()->subDays(45);
        $oldOrder->save();
        OrderItem::create([
            'order_id' => $oldOrder->id,
            'product_id' => $montong->id,
            'quantity' => 1,
            'price_at_purchase' => 250000,
        ]);

        // Semua waktu: Omzet selesai = 500.000 + 250.000 = 750.000; Terjual = 3 buah
        $allRes = $this->actingAs($admin)->get(route('admin.reports', ['period' => 'all']));
        $allRes->assertStatus(200);
        $allRes->assertSee('Rp 750.000');
        $allRes->assertSee('3 Buah');
        $allRes->assertSee('4 Transaksi');
        $allRes->assertSee('DRN-REP-OLD');
        $topVariant = $allRes->viewData('topProducts')->sole();
        $this->assertSame('Durian Montong', $topVariant->product_name);
        $this->assertSame(3, (int) $topVariant->total_qty);
        $this->assertSame(750000, (int) $topVariant->total_sales);

        // 30 hari terakhir: DRN-REP-OLD tidak ikut terhitung
        $days30Res = $this->actingAs($admin)->get(route('admin.reports', ['period' => '30days']));
        $days30Res->assertStatus(200);
        $days30Res->assertSee('Rp 500.000');
        $days30Res->assertSee('2 Buah');
        $days30Res->assertDontSee('DRN-REP-OLD');

        // Bulan ini
        $monthRes = $this->actingAs($admin)->get(route('admin.reports', ['period' => 'month']));
        $monthRes->assertStatus(200);
        $monthRes->assertSee('Rp 500.000');
        $monthRes->assertSee('2 Buah');
        $monthRes->assertSee('DRN-REP-001');
        $monthRes->assertDontSee('DRN-REP-OLD');
        $this->assertSame(2, (int) $monthRes->viewData('topProducts')->sole()->total_qty);
    }

    public function test_qris_replacement_keeps_old_file_until_settings_are_saved(): void
    {
        $disk = Storage::fake('public');
        $oldPath = 'qris/old.jpg';
        $disk->put($oldPath, 'QRIS lama');
        $setting = new Setting(['qris_image_path' => $oldPath]);
        $setting->id = 1;
        $setting->save();
        $fail = true;
        Setting::updated(function () use (&$fail) {
            if ($fail) {
                throw new \RuntimeException('Simulasi kegagalan simpan pengaturan.');
            }
        });
        $settings = [
            'warranty_text' => 'Kebijakan garansi.',
            'shipping_rules_text' => 'Admin konfirmasi ongkir.',
            'shipping_fee_deadline_days' => 2,
        ];

        $this->actingAs($this->createAdmin())->put(route('admin.settings.update'), [
            ...$settings, 'qris_image' => UploadedFile::fake()->image('first.jpg'),
        ])->assertServerError();
        $this->assertSame($oldPath, $setting->fresh()->qris_image_path);
        $this->assertSame([$oldPath], $disk->allFiles('qris'));

        $fail = false;
        $this->put(route('admin.settings.update'), [
            ...$settings, 'qris_image' => UploadedFile::fake()->image('second.jpg'),
        ])->assertRedirect(route('admin.settings'));
        $activePath = $setting->fresh()->qris_image_path;
        $this->assertNotSame($oldPath, $activePath);
        $this->assertSame([$activePath], $disk->allFiles('qris'));
    }

    public function test_admin_reports_paginates_order_history(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createBuyer();

        for ($i = 1; $i <= 12; $i++) {
            $ts = Carbon::now()->subMinutes(12 - $i);
            $order = new Order([
                'code' => sprintf('DRN-PAG-%02d', $i),
                'user_id' => $buyer->id,
                'status' => Order::STATUS_COMPLETED,
                'type' => Product::TYPE_READY,
                'total_price' => 200000,
                'negotiation_status' => Order::NEGO_NONE,
                'shipping_address' => 'Surabaya',
                'checkout_at' => $ts,
                'terms_accepted_at' => $ts,
                'completed_at' => $ts,
            ]);
            $order->created_at = $ts;
            $order->updated_at = $ts;
            $order->save();
        }

        $page1 = $this->actingAs($admin)->get(route('admin.reports', ['period' => 'all']));
        $page1->assertStatus(200);
        $page1->assertSee('DRN-PAG-12');
        $page1->assertDontSee('DRN-PAG-01');

        $page2 = $this->actingAs($admin)->get(route('admin.reports', ['period' => 'all', 'page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('DRN-PAG-01');
    }

    public function test_only_order_owner_and_admin_can_view_private_proof(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createBuyer();
        $ts = Carbon::now();

        Storage::fake('local')->put('proofs/receipt.jpg', 'private proof');
        $otherBuyer = $this->createBuyer('6281234567891');

        Order::create([
            'code' => 'DRN-PROOF-01',
            'user_id' => $buyer->id,
            'status' => Order::STATUS_WAITING_VERIFICATION,
            'type' => Product::TYPE_READY,
            'total_price' => 250000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Surabaya',
            'checkout_at' => $ts,
            'terms_accepted_at' => $ts,
            'proof_path' => 'proofs/receipt.jpg',
            'proof_upload_count' => 1,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.orders.show', 'DRN-PROOF-01'));
        $response->assertStatus(200);
        $url = route('orders.proof', 'DRN-PROOF-01');
        $response->assertSee($url);
        $this->get($url)->assertOk()->assertStreamedContent('private proof');
        $this->actingAs($buyer)->get($url)->assertOk()->assertStreamedContent('private proof');
        $this->actingAs($otherBuyer)->get($url)->assertNotFound();
    }

    public function test_buyer_review_enforces_completed_status_ownership_and_validation(): void
    {
        $buyer = $this->createBuyer();
        $otherBuyer = $this->createBuyer('6281234567892');
        $category = Category::create(['name' => 'Musang King', 'slug' => 'musang-king']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Musang King',
            'size' => 'M',
            'est_weight_gram' => 1800,
            'price' => 300000,
            'stock' => 1,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);

        $now = Carbon::now();
        $order = Order::create([
            'code' => 'DRN-REV-01',
            'user_id' => $buyer->id,
            'status' => Order::STATUS_SHIPPED,
            'type' => Product::TYPE_READY,
            'total_price' => 300000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Surabaya',
            'checkout_at' => $now,
            'terms_accepted_at' => $now,
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price_at_purchase' => 300000,
        ]);

        // Pesanan belum selesai tidak boleh diulas
        $this->actingAs($buyer)
            ->post(route('buyer.review.store', $order->code), ['rating' => 5, 'comment' => 'Mantap sekali rasanya.'])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseCount('reviews', 0);

        $order->update(['status' => Order::STATUS_COMPLETED, 'completed_at' => $now]);

        // Pembeli lain tidak boleh mengulas pesanan milik pembeli ini
        $this->actingAs($otherBuyer)
            ->post(route('buyer.review.store', $order->code), ['rating' => 5, 'comment' => 'Bukan pesanan saya.'])
            ->assertNotFound();
        $this->assertDatabaseCount('reviews', 0);

        // Input rating dan komentar harus memenuhi batas validasi
        $this->actingAs($buyer)
            ->post(route('buyer.review.store', $order->code), ['rating' => 6, 'comment' => 'oke'])
            ->assertSessionHasErrors(['rating', 'comment']);
        $this->assertDatabaseCount('reviews', 0);

        // Pemilik pesanan selesai dengan input valid berhasil menyimpan ulasan
        $this->actingAs($buyer)
            ->post(route('buyer.review.store', $order->code), ['rating' => 5, 'comment' => 'Daging tebal dan manis legit.'])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseHas('reviews', [
            'order_id' => $order->id,
            'user_id' => $buyer->id,
            'product_id' => $product->id,
            'rating' => 5,
        ]);
    }
}

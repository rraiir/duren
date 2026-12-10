<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MasterDurianAndArticleTest extends TestCase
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

    private function createBuyer(): User
    {
        $role = Role::firstOrCreate(['name' => Role::BUYER], ['label' => 'Pembeli']);

        return User::create([
            'name' => 'Pembeli Uji',
            'phone' => '6281234567890',
            'password' => Hash::make('pembeli123'),
            'role_id' => $role->id,
            'is_active' => true,
        ]);
    }

    private function createCategory(string $name = 'Durian Montong', string $slug = 'durian-montong', int $rate = 100000): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => $slug,
            'price_per_kg' => $rate,
            'description' => 'Kategori pengujian',
        ]);
    }

    public function test_admin_durian_list_supports_search_filter_and_pagination(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory();

        for ($i = 1; $i <= 10; $i++) {
            Product::create([
                'category_id' => $category->id,
                'name' => sprintf('Varian Durian %02d', $i),
                'size' => 'M',
                'est_weight_gram' => 2000,
                'price' => 200000 + ($i * 5000),
                'stock' => $i === 10 ? 0 : 1,
                'type' => Product::TYPE_READY,
                'is_active' => $i !== 9,
            ]);
        }

        $page1 = $this->actingAs($admin)->get(route('admin.durian.index'));
        $page1->assertStatus(200);
        $page1->assertSee('Semua (10)');
        $page1->assertSee('Varian Durian 01');
        $page1->assertDontSee('Varian Durian 10');

        $page2 = $this->actingAs($admin)->get(route('admin.durian.index', ['page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('Varian Durian 10');

        $searchRes = $this->actingAs($admin)->get(route('admin.durian.index', ['search' => 'Durian 10']));
        $searchRes->assertStatus(200);
        $searchRes->assertSee('Varian Durian 10');
        $searchRes->assertDontSee('Varian Durian 01');

        $soldOutRes = $this->actingAs($admin)->get(route('admin.durian.index', ['filter' => 'sold-out']));
        $soldOutRes->assertStatus(200);
        $soldOutRes->assertSee('Varian Durian 10');
        $soldOutRes->assertDontSee('Varian Durian 01');

        $inactiveRes = $this->actingAs($admin)->get(route('admin.durian.index', ['filter' => 'inactive']));
        $inactiveRes->assertStatus(200);
        $inactiveRes->assertSee('Varian Durian 09');
        $inactiveRes->assertDontSee('Varian Durian 01');
    }

    public function test_admin_can_create_update_toggle_and_delete_unused_durian(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory('Musang King', 'musang-king', 200000);

        $invalid = $this->actingAs($admin)->post(route('admin.durian.store'), [
            'category_id' => $category->id,
            'est_weight_gram' => 50,
        ]);
        $invalid->assertSessionHasErrors('est_weight_gram');

        $storeRes = $this->actingAs($admin)->post(route('admin.durian.store'), [
            'category_id' => $category->id,
            'est_weight_gram' => 1900,
            'description' => 'Manis legit creamy',
            'is_active' => '1',
        ]);
        $storeRes->assertRedirect(route('admin.durian.index'));
        $storeRes->assertSessionHas('success');

        $product = Product::where('name', 'Musang King')->firstOrFail();
        $category->update(['price_per_kg' => 175000]);

        $updateRes = $this->actingAs($admin)->put(route('admin.durian.update', $product->id), [
            'category_id' => $category->id,
            'est_weight_gram' => 2600,
            'is_active' => '1',
        ]);
        $updateRes->assertRedirect(route('admin.durian.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Musang King',
            'size' => 'L',
            'price' => 455000,
            'stock' => 1,
            'type' => Product::TYPE_READY,
            'price_per_kg' => 175000,
        ]);

        $toggleRes = $this->actingAs($admin)->post(route('admin.durian.toggle', $product->id));
        $toggleRes->assertRedirect(route('admin.durian.index'));
        $this->assertFalse($product->fresh()->is_active);

        $deleteRes = $this->actingAs($admin)->delete(route('admin.durian.destroy', $product->id));
        $deleteRes->assertRedirect(route('admin.durian.index'));
        $deleteRes->assertSessionHas('success');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_saves_one_weighed_fruit_and_calculates_price_from_kilogram_rate(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory('Musang King', 'musang-king', 150000);

        $response = $this->actingAs($admin)->post(route('admin.durian.store'), [
            'category_id' => $category->id,
            'est_weight_gram' => 1650,
            'stock' => 12,
            'type' => 'preorder',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.durian.index'));
        $this->assertDatabaseHas('products', [
            'size' => 'M',
            'est_weight_gram' => 1650,
            'price_per_kg' => 150000,
            'price' => 247500,
            'stock' => 1,
            'type' => Product::TYPE_READY,
        ]);
        $this->assertSame('1,655 kg', (new Product(['est_weight_gram' => 1655]))->formatted_weight);

        $product = Product::where('category_id', $category->id)->firstOrFail();
        $this->assertSame('1,65 kg', $product->formatted_weight);
        $category->update(['price_per_kg' => 200000]);
        $this->actingAs($admin)->put(route('admin.durian.update', $product->id), [
            'category_id' => $category->id,
            'est_weight_gram' => 2800,
            'is_active' => '1',
        ])->assertRedirect(route('admin.durian.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'size' => 'L',
            'price_per_kg' => 200000,
            'price' => 560000,
            'stock' => 1,
        ]);
    }

    public function test_buyer_can_filter_weighed_fruit_by_variety_and_see_unit_rate(): void
    {
        $buyer = $this->createBuyer();
        $musang = $this->createCategory('Musang King', 'musang-king', 150000);
        $bawor = $this->createCategory('Bawor', 'bawor', 100000);

        foreach ([[$musang, 'Musang King', 1650, 150000, 247500], [$bawor, 'Bawor', 2100, 100000, 210000]] as [$category, $name, $weight, $rate, $price]) {
            Product::create([
                'category_id' => $category->id,
                'name' => $name,
                'size' => Product::sizeForWeightGram($weight),
                'est_weight_gram' => $weight,
                'price_per_kg' => $rate,
                'price' => $price,
                'stock' => 1,
                'type' => Product::TYPE_READY,
                'is_active' => true,
            ]);
        }

        $soldOut = Product::where('category_id', $musang->id)->firstOrFail()->replicate();
        $soldOut->stock = 0;
        $soldOut->save();

        $response = $this->actingAs($buyer)->get(route('buyer.catalog', ['category' => 'musang-king']));

        $response->assertOk();
        $response->assertSee('Musang King');
        $response->assertDontSee('data-id="' . Product::where('category_id', $bawor->id)->value('id') . '"', false);
        $response->assertSee('Rp 150.000 / kg');
        $response->assertSee('Rp 247.500');
        $response->assertDontSee('data-id="' . $soldOut->id . '"', false);
    }

    public function test_buyer_catalog_paginates_individual_fruit_listings(): void
    {
        $buyer = $this->createBuyer();
        $category = $this->createCategory('Musang King', 'musang-king', 150000);

        for ($index = 1; $index <= 13; $index++) {
            $weight = 1000 + $index * 50;
            Product::create([
                'category_id' => $category->id,
                'name' => $category->name,
                'size' => Product::sizeForWeightGram($weight),
                'est_weight_gram' => $weight,
                'price_per_kg' => $category->price_per_kg,
                'price' => (int) round($category->price_per_kg * $weight / 1000),
                'stock' => 1,
                'type' => Product::TYPE_READY,
                'is_active' => true,
            ]);
        }

        $response = $this->actingAs($buyer)->get(route('buyer.catalog', ['category' => $category->slug]));

        $response->assertOk();
        $response->assertSee('page=2');
        $response->assertDontSee('1,65 kg');
    }

    public function test_unconfirmed_legacy_fruit_stays_hidden_until_admin_reweighs_it(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createBuyer();
        $category = $this->createCategory('Musang King', 'musang-king', 150000);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => $category->name,
            'size' => 'M',
            'est_weight_gram' => 1655,
            'price_per_kg' => 150000,
            'price' => 248250,
            'stock' => 6,
            'type' => Product::TYPE_READY,
            'is_active' => false,
            'is_weight_confirmed' => false,
        ]);

        $this->actingAs($buyer)->get(route('buyer.catalog'))
            ->assertOk()
            ->assertDontSee('data-id="' . $product->id . '"', false);

        $this->actingAs($admin)->post(route('admin.durian.toggle', $product->id))
            ->assertRedirect(route('admin.durian.index'))
            ->assertSessionHas('error');

        $this->actingAs($admin)->put(route('admin.durian.update', $product->id), [
            'category_id' => $category->id,
            'est_weight_gram' => 1700,
            'is_active' => '1',
        ])->assertRedirect(route('admin.durian.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_weight_confirmed' => true,
            'stock' => 1,
            'est_weight_gram' => 1700,
            'price' => 255000,
        ]);

        $this->actingAs($buyer)->get(route('buyer.catalog', ['category' => 'musang-king']))
            ->assertSee('data-id="' . $product->id . '"', false);
    }

    public function test_admin_cannot_delete_durian_linked_to_order_items_or_cart_items(): void
    {
        $admin = $this->createAdmin();
        $buyer = $this->createBuyer();
        $category = $this->createCategory();

        $orderedProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Montong Terpesan',
            'size' => 'L',
            'est_weight_gram' => 3000,
            'price' => 250000,
            'stock' => 5,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);

        $order = Order::create([
            'code' => 'DRN-TEST-001',
            'user_id' => $buyer->id,
            'status' => Order::STATUS_COMPLETED,
            'type' => Product::TYPE_READY,
            'total_price' => 250000,
            'negotiation_status' => Order::NEGO_NONE,
            'shipping_address' => 'Jl. Pengujian No. 1',
            'checkout_at' => Carbon::now(),
            'terms_accepted_at' => Carbon::now(),
            'completed_at' => Carbon::now(),
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $orderedProduct->id,
            'quantity' => 1,
            'price_at_purchase' => 250000,
        ]);

        $editOrderedProduct = $this->actingAs($admin)->put(route('admin.durian.update', $orderedProduct->id), [
            'category_id' => $category->id,
            'est_weight_gram' => 2800,
            'is_active' => '1',
        ]);
        $editOrderedProduct->assertRedirect(route('admin.durian.index'));
        $editOrderedProduct->assertSessionHas('error');
        $this->assertDatabaseHas('products', [
            'id' => $orderedProduct->id,
            'est_weight_gram' => 3000,
            'price' => 250000,
        ]);

        $orderDeleteRes = $this->actingAs($admin)->delete(route('admin.durian.destroy', $orderedProduct->id));
        $orderDeleteRes->assertRedirect(route('admin.durian.index'));
        $orderDeleteRes->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['id' => $orderedProduct->id]);

        $cartProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Bawor Keranjang',
            'size' => 'M',
            'est_weight_gram' => 2200,
            'price' => 180000,
            'stock' => 4,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);

        CartItem::create([
            'user_id' => $buyer->id,
            'product_id' => $cartProduct->id,
            'quantity' => 2,
        ]);

        $cartDeleteRes = $this->actingAs($admin)->delete(route('admin.durian.destroy', $cartProduct->id));
        $cartDeleteRes->assertRedirect(route('admin.durian.index'));
        $cartDeleteRes->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['id' => $cartProduct->id]);
    }

    public function test_admin_articles_list_supports_search_filter_pagination_and_crud(): void
    {
        $admin = $this->createAdmin();

        for ($i = 1; $i <= 10; $i++) {
            $createdAt = Carbon::now()->subMinutes(10 - $i);
            $article = new Article([
                'title' => sprintf('Panduan Durian %02d', $i),
                'summary' => 'Ringkasan panduan ' . $i,
                'body' => 'Isi panduan lengkap durian ke-' . $i,
                'is_published' => $i !== 1,
                'published_at' => $i !== 1 ? $createdAt : null,
            ]);
            $article->created_at = $createdAt;
            $article->updated_at = $createdAt;
            $article->save();
        }

        $page1 = $this->actingAs($admin)->get(route('admin.articles.index'));
        $page1->assertStatus(200);
        $page1->assertSee('Semua (10)');
        $page1->assertSee('Panduan Durian 10');
        $page1->assertDontSee('Panduan Durian 01');

        $page2 = $this->actingAs($admin)->get(route('admin.articles.index', ['page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('Panduan Durian 01');

        $searchRes = $this->actingAs($admin)->get(route('admin.articles.index', ['search' => 'Durian 01']));
        $searchRes->assertStatus(200);
        $searchRes->assertSee('Panduan Durian 01');
        $searchRes->assertDontSee('Panduan Durian 10');

        $draftRes = $this->actingAs($admin)->get(route('admin.articles.index', ['filter' => 'draft']));
        $draftRes->assertStatus(200);
        $draftRes->assertSee('Panduan Durian 01');
        $draftRes->assertDontSee('Panduan Durian 10');

        // Store
        $storeRes = $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Baru Uji',
            'summary' => 'Ringkasan artikel baru.',
            'body' => 'Konten lengkap artikel baru.',
            'is_published' => '1',
        ]);
        $storeRes->assertRedirect(route('admin.articles.index'));
        $storeRes->assertSessionHas('success');

        $created = Article::where('title', 'Artikel Baru Uji')->firstOrFail();

        // Update
        $updateRes = $this->actingAs($admin)->put(route('admin.articles.update', $created->id), [
            'title' => 'Artikel Baru Diperbarui',
            'summary' => 'Ringkasan diperbarui.',
            'body' => 'Konten diperbarui.',
            'is_published' => '0',
        ]);
        $updateRes->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', [
            'id' => $created->id,
            'title' => 'Artikel Baru Diperbarui',
            'is_published' => false,
        ]);

        // Destroy
        $deleteRes = $this->actingAs($admin)->delete(route('admin.articles.destroy', $created->id));
        $deleteRes->assertRedirect(route('admin.articles.index'));
        $deleteRes->assertSessionHas('success');
        $this->assertDatabaseMissing('articles', ['id' => $created->id]);
    }

    public function test_failed_article_update_keeps_existing_cover_file(): void
    {
        $disk = Storage::fake('public');
        $admin = $this->createAdmin();
        $coverPath = 'covers/existing.jpg';
        $disk->put($coverPath, 'existing cover');
        $article = Article::create([
            'title' => 'Artikel Sampul',
            'summary' => 'Ringkasan artikel.',
            'body' => 'Isi artikel.',
            'cover_path' => $coverPath,
            'is_published' => true,
        ]);

        $fail = true;
        Article::updating(function () use (&$fail) {
            if ($fail) {
                throw new \RuntimeException('Simulasi kegagalan simpan artikel.');
            }
        });

        try {
            $this->actingAs($admin)->put(route('admin.articles.update', $article), [
                'title' => 'Artikel Sampul Baru',
                'summary' => 'Ringkasan baru.',
                'body' => 'Isi baru.',
                'is_published' => '1',
                'cover' => UploadedFile::fake()->image('replacement.jpg'),
            ])->assertServerError();

            $this->assertDatabaseHas('articles', [
                'id' => $article->id,
                'title' => 'Artikel Sampul',
                'cover_path' => $coverPath,
            ]);
            $this->assertSame($coverPath, $article->fresh()->cover_path);
            $disk->assertExists($coverPath);
            $this->assertSame([$coverPath], $disk->allFiles('covers'));
        } finally {
            $fail = false;
            Article::flushEventListeners();
        }
    }

    public function test_failed_article_delete_keeps_existing_cover_file(): void
    {
        $disk = Storage::fake('public');
        $admin = $this->createAdmin();
        $coverPath = 'covers/existing.jpg';
        $disk->put($coverPath, 'existing cover');
        $article = Article::create([
            'title' => 'Artikel Sampul',
            'summary' => 'Ringkasan artikel.',
            'body' => 'Isi artikel.',
            'cover_path' => $coverPath,
            'is_published' => true,
        ]);

        $fail = true;
        Article::deleting(function () use (&$fail) {
            if ($fail) {
                throw new \RuntimeException('Simulasi kegagalan hapus artikel.');
            }
        });

        try {
            $this->actingAs($admin)->delete(route('admin.articles.destroy', $article))
                ->assertServerError();

            $this->assertDatabaseHas('articles', [
                'id' => $article->id,
                'title' => 'Artikel Sampul',
                'cover_path' => $coverPath,
            ]);
            $disk->assertExists($coverPath);
        } finally {
            $fail = false;
            Article::flushEventListeners();
        }
    }
}

<?php

namespace Tests\Feature;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $adminRole = Role::firstOrCreate(['name' => Role::ADMIN], ['label' => 'Administrator']);

        return User::create([
            'name' => 'Admin DuREN',
            'phone' => '62881081111833',
            'password' => Hash::make('rahasia123'),
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);
    }

    private function createBuyer(): User
    {
        $buyerRole = Role::firstOrCreate(['name' => Role::BUYER], ['label' => 'Pembeli']);

        return User::create([
            'name' => 'Pembeli Uji',
            'phone' => '6281234567890',
            'password' => Hash::make('pembeli123'),
            'role_id' => $buyerRole->id,
            'is_active' => true,
        ]);
    }

    public function test_update_category_request_extends_store_category_request(): void
    {
        $this->assertTrue(is_subclass_of(UpdateCategoryRequest::class, StoreCategoryRequest::class));
    }

    public function test_non_admin_cannot_access_admin_category_routes(): void
    {
        $this->get('/admin/kategori')->assertRedirect(route('login'));

        $buyer = $this->createBuyer();
        $this->actingAs($buyer)->get('/admin/kategori')->assertStatus(403);
        $this->actingAs($buyer)->post('/admin/kategori', ['name' => 'Test'])->assertStatus(403);
    }

    public function test_admin_can_crud_categories_with_search_and_pagination(): void
    {
        $admin = $this->createAdmin();

        // Create 12 categories to test pagination (paginate 10)
        for ($i = 1; $i <= 12; $i++) {
            Category::create([
                'name' => sprintf('Kategori Durian %02d', $i),
                'slug' => sprintf('kategori-durian-%02d', $i),
                'description' => 'Deskripsi kategori ' . $i,
            ]);
        }

        // Index & pagination page 2
        $page1 = $this->actingAs($admin)->get(route('admin.categories.index'));
        $page1->assertStatus(200);
        $page1->assertSee('Kategori Durian 01');
        $page1->assertDontSee('Kategori Durian 12');

        $page2 = $this->actingAs($admin)->get(route('admin.categories.index', ['page' => 2]));
        $page2->assertStatus(200);
        $page2->assertSee('Kategori Durian 12');

        // Search using whereLike
        $searchRes = $this->actingAs($admin)->get(route('admin.categories.index', ['search' => 'Durian 12']));
        $searchRes->assertStatus(200);
        $searchRes->assertSee('Kategori Durian 12');
        $searchRes->assertDontSee('Kategori Durian 01');

        // Store with auto-slug & Indonesian validation
        $invalid = $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => '']);
        $invalid->assertSessionHasErrors('name');

        $storeRes = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Durian Organik Pilihan',
            'slug' => '',
            'price_per_kg' => '30.000',
            'description' => 'Hasil kebun organik tanpa karbit.',
        ]);
        $storeRes->assertRedirect(route('admin.categories.index'));
        $storeRes->assertSessionHas('success');

        $created = Category::where('slug', 'durian-organik-pilihan')->firstOrFail();

        // Update
        $updateRes = $this->actingAs($admin)->put(route('admin.categories.update', $created), [
            'name' => 'Durian Organik Super',
            'slug' => 'durian-organik-pilihan',
            'price_per_kg' => '35.000',
            'description' => 'Deskripsi diperbarui.',
        ]);
        $updateRes->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $created->id,
            'name' => 'Durian Organik Super',
        ]);

        // Delete unused category succeeds
        $deleteRes = $this->actingAs($admin)->delete(route('admin.categories.destroy', $created));
        $deleteRes->assertRedirect(route('admin.categories.index'));
        $deleteRes->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $created->id]);
    }

    public function test_category_validation_error_is_rendered_once(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin)
            ->from(route('admin.categories.index'))
            ->followingRedirects()
            ->post(route('admin.categories.store'), ['name' => '']);

        $this->assertSame(1, substr_count($response->getContent(), 'Nama kategori durian wajib diisi.'));
    }

    public function test_admin_cannot_delete_category_that_still_has_products(): void
    {
        $admin = $this->createAdmin();

        $category = Category::create([
            'name' => 'Durian Unggulan',
            'slug' => 'durian-unggulan',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Montong Parigi',
            'size' => 'L',
            'est_weight_gram' => 3000,
            'price' => 250000,
            'stock' => 5,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));
        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_product_with_category_and_validation_requires_category(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create([
            'name' => 'Durian Montong',
            'slug' => 'durian-montong',
        ]);

        // Missing category_id fails validation
        $badRes = $this->actingAs($admin)->post(route('admin.durian.store'), [
            'size' => 'M',
            'est_weight_gram' => 2200,
        ]);
        $badRes->assertSessionHasErrors('category_id');

        // Valid category_id creates product linked to category
        $goodRes = $this->actingAs($admin)->post(route('admin.durian.store'), [
            'category_id' => $category->id,
            'size' => 'M',
            'est_weight_gram' => 2200,
            'is_active' => '1',
        ]);
        $goodRes->assertRedirect(route('admin.durian.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Durian Montong',
            'category_id' => $category->id,
        ]);

        // Admin durian page renders category name and select dropdown
        $durianPage = $this->actingAs($admin)->get(route('admin.durian.index'));
        $durianPage->assertStatus(200);
        $durianPage->assertSee('Durian Montong');
        $durianPage->assertSee('Kategori Durian');
    }

    public function test_category_rate_update_reprices_unsold_weighed_fruit(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create([
            'name' => 'Musang King',
            'slug' => 'musang-king',
            'price_per_kg' => 150000,
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => $category->name,
            'size' => 'M',
            'est_weight_gram' => 1650,
            'price_per_kg' => 150000,
            'price' => 247500,
            'stock' => 1,
            'type' => Product::TYPE_READY,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Musang King',
            'slug' => 'musang-king',
            'price_per_kg' => '175.000',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price_per_kg' => 175000,
            'price' => 288750,
        ]);
    }
}

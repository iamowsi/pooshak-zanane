<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::query()->create([
            'name' => 'مدیر تست',
            'email' => 'admin@test.local',
            'password' => 'Password@123',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    private function createCustomer(): User
    {
        return User::query()->create([
            'name' => 'مشتری تست',
            'email' => 'customer@test.local',
            'password' => 'Password@123',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_registration_always_assigns_customer_role(): void
    {
        $this->post(route('register.submit'), [
            'name' => 'کاربر جدید',
            'email' => 'new@example.com',
            'phone' => '09121112233',
            'password' => 'Secret1234',
            'role' => 'admin',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function test_admin_can_crud_categories_and_blocks_deleting_non_empty_category(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'مانتو تابستانی',
                'slug' => '',
                'parent_id' => '',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'مانتو تابستانی')->firstOrFail();
        $this->assertSame('مانتو-تابستانی', $category->slug);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'مانتو نخی',
            'slug' => 'manto-nakhi',
            'price' => 900000,
            'is_active' => true,
        ]);

        // Deleting a category with products should be blocked gracefully
        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_update_and_delete_product_with_image_and_variants(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $category = Category::query()->create(['name' => 'شومیز', 'slug' => 'shomiz']);

        $file = UploadedFile::fake()->image('blouse.jpg', 600, 700);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'شومیز ابریشمی راشل',
                'price' => 1150000,
                'description' => 'پارچه لطیف و مناسب مهمانی',
                'is_active' => '1',
                'image' => $file,
                'variants' => [
                    ['color' => 'کرم', 'size' => 'M', 'stock' => 5],
                    ['color' => 'مشکی', 'size' => 'L', 'stock' => 3],
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->with('variants')->where('name', 'شومیز ابریشمی راشل')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
        $this->assertCount(2, $product->variants);
        $this->assertSame(8, $product->total_stock);

        $oldImage = $product->image;
        $newFile = UploadedFile::fake()->image('blouse-v2.png', 600, 700);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'category_id' => $category->id,
                'name' => 'شومیز ابریشمی جدید',
                'price' => 1250000,
                'is_active' => '1',
                'image' => $newFile,
                'variants' => [
                    ['color' => 'سفید', 'size' => 'S', 'stock' => 10],
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh()->load('variants');
        $this->assertSame('شومیز ابریشمی جدید', $product->name);
        $this->assertSame(1250000, $product->price);
        $this->assertCount(1, $product->variants);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image);

        $latestImage = $product->image;
        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($latestImage);
    }

    public function test_admin_can_view_and_update_order_status(): void
    {
        $admin = $this->createAdmin();
        $customer = $this->createCustomer();
        $order = Order::query()->create([
            'user_id' => $customer->id,
            'total_price' => 1200000,
            'status' => Order::STATUS_PENDING,
            'shipping_address' => 'تهران، خیابان آزادی',
            'phone' => '09123456789',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => Order::STATUS_SHIPPED,
        ]);
    }
}

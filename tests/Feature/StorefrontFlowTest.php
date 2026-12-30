<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontFlowTest extends TestCase
{
    use RefreshDatabase;

    private function seedCatalog(): array
    {
        $women = Category::query()->create(['name' => 'زنانه', 'slug' => 'women']);
        $manto = Category::query()->create(['name' => 'مانتو', 'slug' => 'women-manto', 'parent_id' => $women->id]);
        $men = Category::query()->create(['name' => 'مردانه', 'slug' => 'men']);

        $activeManto = Product::query()->create([
            'category_id' => $manto->id,
            'name' => 'مانتو کتان راشل',
            'slug' => 'manto-katan-rachel',
            'description' => 'مانتو بسیار سبک و مناسب بهار',
            'price' => 1500000,
            'is_active' => true,
        ]);
        $mantoVariant = ProductVariant::query()->create([
            'product_id' => $activeManto->id,
            'color' => 'کرمی',
            'size' => 'M',
            'stock' => 4,
        ]);

        $activeTee = Product::query()->create([
            'category_id' => $men->id,
            'name' => 'تیشرت نخی مشکی',
            'slug' => 'tshirt-black-men',
            'description' => 'تیشرت نخ پنبه درجه‌یک',
            'price' => 600000,
            'is_active' => true,
        ]);
        $teeVariant = ProductVariant::query()->create([
            'product_id' => $activeTee->id,
            'color' => 'مشکی',
            'size' => 'L',
            'stock' => 10,
        ]);

        $inactiveProduct = Product::query()->create([
            'category_id' => $men->id,
            'name' => 'محصول مخفی تست',
            'slug' => 'hidden-product',
            'price' => 900000,
            'is_active' => false,
        ]);

        return compact('women', 'manto', 'men', 'activeManto', 'mantoVariant', 'activeTee', 'teeVariant', 'inactiveProduct');
    }

    public function test_homepage_catalog_and_product_filters_work_correctly(): void
    {
        $catalog = $this->seedCatalog();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('مانتو کتان راشل')
            ->assertDontSee('محصول مخفی تست');

        // Filtering by parent category includes child subcategory products
        $this->get(route('products.index', ['category' => 'women']))
            ->assertOk()
            ->assertSee('مانتو کتان راشل')
            ->assertDontSee('تیشرت نخی مشکی');

        // Filtering by price, color, size and search query
        $this->get(route('products.index', [
            'q' => 'تیشرت',
            'color' => 'مشکی',
            'size' => 'L',
            'max_price' => 700000,
        ]))
            ->assertOk()
            ->assertSee('تیشرت نخی مشکی')
            ->assertDontSee('مانتو کتان راشل');

        // Inactive product returns 404 on detail page
        $this->get(route('products.show', $catalog['inactiveProduct']->slug))
            ->assertNotFound();

        $this->get(route('products.show', $catalog['activeManto']->slug))
            ->assertOk()
            ->assertSee('کرمی')
            ->assertSee('1,500,000 تومان');
    }

    public function test_guest_cart_merges_on_login_and_completes_checkout_with_stock_decrement(): void
    {
        $catalog = $this->seedCatalog();
        $admin = User::query()->create([
            'name' => 'مدیر',
            'email' => 'admin@rachel.test',
            'password' => 'Admin@1234',
            'role' => User::ROLE_ADMIN,
        ]);
        $customer = User::query()->create([
            'name' => 'سارا تست',
            'email' => 'sara@rachel.test',
            'password' => 'Secret@1234',
            'role' => User::ROLE_CUSTOMER,
        ]);

        // Guest adds 2 mantos to cart (stored in session)
        $this->post(route('cart.store'), [
            'product_id' => $catalog['activeManto']->id,
            'variant_id' => $catalog['mantoVariant']->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('مانتو کتان راشل')
            ->assertSee('3,000,000 تومان');

        // Guest logs in -> cart merges into DB carts table
        $this->post(route('login.submit'), [
            'email' => $customer->email,
            'password' => 'Secret@1234',
        ])->assertRedirect(route('home'));

        $this->assertDatabaseHas('carts', [
            'user_id' => $customer->id,
            'product_id' => $catalog['activeManto']->id,
            'variant_id' => $catalog['mantoVariant']->id,
            'quantity' => 2,
        ]);

        $itemKey = CartService::makeKey($catalog['activeManto']->id, $catalog['mantoVariant']->id);

        // AJAX exceeding stock fails cleanly with 422
        $this->actingAs($customer)
            ->patchJson(route('cart.update', $itemKey), ['quantity' => 9])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        // AJAX valid update to 3 items succeeds
        $this->actingAs($customer)
            ->patchJson(route('cart.update', $itemKey), ['quantity' => 3])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'quantity' => 3,
                'total_price' => 4500000,
                'cart_count' => 3,
            ]);

        // Checkout with simulated online payment creates paid order & decrements stock
        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'phone' => '09120001122',
                'shipping_address' => 'تهران، میدان ونک، پلاک ۱۲',
                'payment_method' => 'online_demo',
                'save_profile' => '1',
            ])
            ->assertRedirect();

        $order = Order::query()->with('items')->where('user_id', $customer->id)->firstOrFail();
        $this->assertSame(4500000, $order->total_price);
        $this->assertSame(Order::STATUS_PAID, $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame('کرمی', $order->items->first()->color);
        $this->assertSame('M', $order->items->first()->size);

        // Stock decremented from 4 to 1
        $this->assertSame(1, $catalog['mantoVariant']->fresh()->stock);

        // Cart is cleared
        $this->assertSame(0, Cart::query()->where('user_id', $customer->id)->count());

        // User profile reflects saved phone & address
        $this->assertSame('09120001122', $customer->fresh()->phone);

        // Other customer cannot view this order
        $otherCustomer = User::query()->create([
            'name' => 'مشتری دیگر',
            'email' => 'other@rachel.test',
            'password' => 'Secret@1234',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $this->actingAs($otherCustomer)
            ->get(route('profile.orders.show', $order))
            ->assertForbidden();

        // Admin updates order status and customer sees it in profile
        $this->actingAs($admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->actingAs($customer)
            ->get(route('profile.index'))
            ->assertOk()
            ->assertSee('ارسال‌شده');
    }

    public function test_admin_added_product_immediately_appears_in_storefront(): void
    {
        $admin = User::query()->create([
            'name' => 'مدیر',
            'email' => 'admin2@rachel.test',
            'password' => 'Admin@1234',
            'role' => User::ROLE_ADMIN,
        ]);
        $category = Category::query()->create(['name' => 'شال و روسری', 'slug' => 'scarf']);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'شال ابریشم مجلسی راشل',
            'price' => 740000,
            'is_active' => '1',
            'variants' => [
                ['color' => 'زرشکی', 'size' => 'فری سایز', 'stock' => 12],
            ],
        ])->assertRedirect(route('admin.products.index'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('شال ابریشم مجلسی راشل')
            ->assertSee('740,000 تومان');
    }
}

<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\SlugHelper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@rachel.ir'],
            [
                'name' => 'مدیر پوشاک راشل',
                'password' => 'Admin@1234',
                'phone' => '09120000001',
                'address' => 'تهران، خیابان ولیعصر، فروشگاه مرکزی پوشاک راشل',
                'role' => User::ROLE_ADMIN,
            ]
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'sara@example.com'],
            [
                'name' => 'سارا محمدی',
                'password' => 'Customer@1234',
                'phone' => '09123456789',
                'address' => 'تهران، سعادت‌آباد، بلوار دریا، پلاک ۲۴، واحد ۳',
                'role' => User::ROLE_CUSTOMER,
            ]
        );

        // Categories (Root + Children)
        $women = Category::query()->updateOrCreate(
            ['slug' => 'women'],
            ['name' => 'زنانه', 'parent_id' => null]
        );
        $men = Category::query()->updateOrCreate(
            ['slug' => 'men'],
            ['name' => 'مردانه', 'parent_id' => null]
        );

        $categories = [
            'women-manto' => Category::query()->updateOrCreate(
                ['slug' => 'women-manto'],
                ['name' => 'مانتو و کت زنانه', 'parent_id' => $women->id]
            ),
            'women-blouse' => Category::query()->updateOrCreate(
                ['slug' => 'women-blouse'],
                ['name' => 'شومیز و بلوز زنانه', 'parent_id' => $women->id]
            ),
            'women-pants' => Category::query()->updateOrCreate(
                ['slug' => 'women-pants'],
                ['name' => 'شلوار زنانه', 'parent_id' => $women->id]
            ),
            'men-tshirt' => Category::query()->updateOrCreate(
                ['slug' => 'men-tshirt'],
                ['name' => 'تیشرت مردانه', 'parent_id' => $men->id]
            ),
            'men-shirt' => Category::query()->updateOrCreate(
                ['slug' => 'men-shirt'],
                ['name' => 'پیراهن مردانه', 'parent_id' => $men->id]
            ),
            'men-pants' => Category::query()->updateOrCreate(
                ['slug' => 'men-pants'],
                ['name' => 'شلوار مردانه', 'parent_id' => $men->id]
            ),
        ];

        $sampleProducts = [
            [
                'category' => 'women-manto',
                'name' => 'مانتو کتان راشل مدل کلاسیک',
                'slug' => 'manto-katan-rachel-classic',
                'price' => 1850000,
                'description' => 'مانتو کتان نخ با تنخور آزاد و دوخت مزونی، مناسب استفاده روزمره و نیمه‌رسمی در فصل‌های معتدل.',
                'is_active' => true,
                'palette' => [242, 242, 242, 16, 16, 16],
                'label' => 'RACHEL MANTO',
                'variants' => [
                    ['color' => 'کرمی', 'size' => 'S', 'stock' => 6],
                    ['color' => 'کرمی', 'size' => 'M', 'stock' => 10],
                    ['color' => 'مشکی', 'size' => 'M', 'stock' => 8],
                    ['color' => 'مشکی', 'size' => 'L', 'stock' => 5],
                ],
            ],
            [
                'category' => 'women-blouse',
                'name' => 'شومیز لینن یقه برگردان',
                'slug' => 'shomiz-linen-collar',
                'price' => 980000,
                'description' => 'شومیز سبک و خنک از جنس لینن طبیعی، با دکمه‌های صدفی و ایستایی مرتب.',
                'is_active' => true,
                'palette' => [26, 26, 26, 242, 242, 242],
                'label' => 'LINEN BLOUSE',
                'variants' => [
                    ['color' => 'سفید', 'size' => 'S', 'stock' => 7],
                    ['color' => 'سفید', 'size' => 'M', 'stock' => 12],
                    ['color' => 'آبی آسمانی', 'size' => 'M', 'stock' => 4],
                    ['color' => 'آبی آسمانی', 'size' => 'L', 'stock' => 6],
                ],
            ],
            [
                'category' => 'women-pants',
                'name' => 'شلوار پارچه‌ای واید زنانه',
                'slug' => 'shalvar-wide-women',
                'price' => 1290000,
                'description' => 'شلوار راسته گشاد با پارچه مازراتی درجه‌یک، کمر بلند و افت پارچه بسیار شیک.',
                'is_active' => true,
                'palette' => [226, 226, 226, 20, 20, 20],
                'label' => 'WIDE TROUSER',
                'variants' => [
                    ['color' => 'مشکی', 'size' => '36', 'stock' => 5],
                    ['color' => 'مشکی', 'size' => '38', 'stock' => 9],
                    ['color' => 'نسکافه‌ای', 'size' => '40', 'stock' => 3],
                ],
            ],
            [
                'category' => 'men-tshirt',
                'name' => 'تیشرت نخی یقه گرد مردانه',
                'slug' => 'tshirt-cotton-men',
                'price' => 590000,
                'description' => 'تیشرت ۱۰۰ درصد نخ پنبه با ضخامت استاندارد، بدون تغییر رنگ و آبرفت پس از شستشو.',
                'is_active' => true,
                'palette' => [18, 18, 18, 240, 240, 240],
                'label' => 'COTTON TEE',
                'variants' => [
                    ['color' => 'سرمه‌ای', 'size' => 'M', 'stock' => 14],
                    ['color' => 'سرمه‌ای', 'size' => 'L', 'stock' => 18],
                    ['color' => 'سفید', 'size' => 'XL', 'stock' => 11],
                ],
            ],
            [
                'category' => 'men-shirt',
                'name' => 'پیراهن آکسفورد اسلیم فیت مردانه',
                'slug' => 'shirt-oxford-slim-men',
                'price' => 1420000,
                'description' => 'پیراهن آکسفورد با الگوی اسلیم فیت، مناسب استایل اداری و مهمانی.',
                'is_active' => true,
                'palette' => [236, 236, 236, 18, 18, 18],
                'label' => 'OXFORD SHIRT',
                'variants' => [
                    ['color' => 'آبی روشن', 'size' => 'M', 'stock' => 6],
                    ['color' => 'آبی روشن', 'size' => 'L', 'stock' => 8],
                    ['color' => 'سفید', 'size' => 'L', 'stock' => 2],
                ],
            ],
            [
                'category' => 'men-pants',
                'name' => 'شلوار کتان چینو مردانه',
                'slug' => 'chino-pants-men',
                'price' => 1350000,
                'description' => 'شلوار چینو کشی با پارچه ترک، دوام بالا و راحتی مناسب استفاده روزمره.',
                'is_active' => false,
                'palette' => [42, 42, 42, 238, 238, 238],
                'label' => 'CHINO PANTS',
                'variants' => [
                    ['color' => 'خاکی', 'size' => '32', 'stock' => 0],
                    ['color' => 'زیتونی', 'size' => '34', 'stock' => 0],
                ],
            ],
        ];

        $seededProducts = [];
        foreach ($sampleProducts as $data) {
            $imagePath = $this->generateSampleImage($data['slug'], $data['label'], $data['palette']);
            $slug = SlugHelper::make($data['slug']);

            $product = Product::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'image' => $imagePath,
                    'is_active' => $data['is_active'],
                ]
            );

            foreach ($data['variants'] as $variant) {
                ProductVariant::query()->updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'color' => $variant['color'],
                        'size' => $variant['size'],
                    ],
                    ['stock' => $variant['stock']]
                );
            }

            $seededProducts[] = $product;
        }

        // Seed sample orders only once
        if (Order::query()->count() === 0 && count($seededProducts) >= 4) {
            $order1 = Order::query()->create([
                'user_id' => $customer->id,
                'total_price' => 1850000 + (590000 * 2),
                'status' => Order::STATUS_PENDING,
                'shipping_address' => $customer->address,
                'phone' => $customer->phone,
            ]);
            $order1->items()->createMany([
                [
                    'product_id' => $seededProducts[0]->id,
                    'product_name' => $seededProducts[0]->name,
                    'color' => 'کرمی',
                    'size' => 'M',
                    'quantity' => 1,
                    'price' => 1850000,
                ],
                [
                    'product_id' => $seededProducts[3]->id,
                    'product_name' => $seededProducts[3]->name,
                    'color' => 'سرمه‌ای',
                    'size' => 'L',
                    'quantity' => 2,
                    'price' => 590000,
                ],
            ]);

            $order2 = Order::query()->create([
                'user_id' => $customer->id,
                'total_price' => 980000,
                'status' => Order::STATUS_DELIVERED,
                'shipping_address' => $customer->address,
                'phone' => $customer->phone,
            ]);
            $order2->items()->create([
                'product_id' => $seededProducts[1]->id,
                'product_name' => $seededProducts[1]->name,
                'color' => 'سفید',
                'size' => 'M',
                'quantity' => 1,
                'price' => 980000,
            ]);
        }

        unset($admin);
    }

    /**
     * Generate a clean placeholder product image in storage/app/public/products via GD.
     *
     * @param  array{0:int,1:int,2:int,3:int,4:int,5:int}  $palette
     */
    private function generateSampleImage(string $slug, string $label, array $palette): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $relativePath = "products/demo-{$slug}.png";
        $disk = Storage::disk('public');

        if ($disk->exists($relativePath)) {
            return $relativePath;
        }

        $width = 600;
        $height = 800;
        $im = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($im, $palette[0], $palette[1], $palette[2]);
        $accent = imagecolorallocate($im, $palette[3], $palette[4], $palette[5]);
        $subtle = imagecolorallocatealpha($im, $palette[3], $palette[4], $palette[5], 102);

        imagefilledrectangle($im, 0, 0, $width, $height, $bg);
        imagerectangle($im, 28, 28, $width - 28, $height - 28, $subtle);
        imagerectangle($im, 46, 46, $width - 46, $height - 46, $accent);

        // Minimalist geometric garment hanger frame
        imagesetthickness($im, 5);
        imagearc($im, 300, 250, 50, 50, 180, 30, $accent);
        imageline($im, 300, 275, 300, 308, $accent);
        imageline($im, 300, 308, 175, 385, $accent);
        imageline($im, 300, 308, 425, 385, $accent);
        imageline($im, 175, 385, 425, 385, $accent);
        imagesetthickness($im, 2);
        imageline($im, 210, 520, 390, 520, $subtle);
        imagesetthickness($im, 1);

        // Editorial typography
        $brand = 'RACHEL STUDIO';
        imagestring($im, 5, (int) (($width - strlen($brand) * 9) / 2), 548, $brand, $accent);
        imagestring($im, 4, (int) (($width - strlen($label) * 8) / 2), 580, $label, $accent);
        $edition = 'MONOCHROME EDIT';
        imagestring($im, 2, (int) (($width - strlen($edition) * 6) / 2), 710, $edition, $subtle);

        ob_start();
        imagepng($im);
        $pngData = ob_get_clean();
        imagedestroy($im);

        if ($pngData === false) {
            return null;
        }

        $disk->put($relativePath, $pngData);

        return $relativePath;
    }
}

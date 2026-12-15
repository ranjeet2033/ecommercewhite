<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\ProductQuestion;
use App\Models\Customer;

class StreetwearProductsSeeder extends Seeder
{
    public function run(): void
    {
        $teesCat = Category::firstOrCreate(['slug' => 'oversized-tees'], ['name' => 'Oversized Tees', 'is_active' => true]);
        $shirtsCat = Category::firstOrCreate(['slug' => 'shirts'], ['name' => 'Gen-Z Shirts', 'is_active' => true]);
        $hoodiesCat = Category::firstOrCreate(['slug' => 'hoodies'], ['name' => 'Hoodies & Sweats', 'is_active' => true]);
        $cargosCat = Category::firstOrCreate(['slug' => 'cargos'], ['name' => 'Cargos & Denim', 'is_active' => true]);

        $brand = Brand::firstOrCreate(['slug' => 'jyc-lab'], ['name' => 'JYC LAB']);

        $tees = [
            ['name' => 'Acid Wash Volt Backprint Tee', 'price' => 1199, 'image' => 'images/prod_acid_tee.jpg', 'material' => 'Cotton', 'occasion' => 'Street', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Boxy Off-White Puff Print Tee', 'price' => 999, 'image' => 'images/prod_white_tee.svg', 'material' => 'Cotton', 'occasion' => 'Campus', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
            ['name' => 'Archive Drop-Shoulder Charcoal Tee', 'price' => 1099, 'image' => 'images/cat_tees.jpg', 'material' => 'French Terry', 'occasion' => 'Street', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => false],
            ['name' => 'Cyber Grid Oversized Graphic Tee', 'price' => 1299, 'image' => 'images/prod_acid_tee.jpg', 'material' => 'Cotton', 'occasion' => 'Party', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
            ['name' => 'Vintage Washed Black Street Tee', 'price' => 899, 'image' => 'images/cat_tees.jpg', 'material' => 'Cotton', 'occasion' => 'Casual', 'is_best_seller' => false, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Cream Minimal Emblem Boxy Tee', 'price' => 849, 'image' => 'images/prod_white_tee.svg', 'material' => 'Cotton', 'occasion' => 'Campus', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => false],
            ['name' => 'Midnight 260 GSM Heavy Tee', 'price' => 1399, 'image' => 'images/prod_acid_tee.jpg', 'material' => 'French Terry', 'occasion' => 'Street', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
            ['name' => 'Raw Stitch Drop-Shoulder Tee', 'price' => 949, 'image' => 'images/fabric_gsm.jpg', 'material' => 'Cotton', 'occasion' => 'Casual', 'is_best_seller' => false, 'is_new_arrival' => false, 'is_featured' => false],
        ];

        $shirts = [
            ['name' => 'Sage Geometric Cuban Collar Shirt', 'price' => 1499, 'image' => 'images/prod_cuban_shirt.svg', 'material' => 'Linen', 'occasion' => 'Party', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Dark Checkered Flannel Overshirt', 'price' => 1799, 'image' => 'images/prod_flannel_shirt.svg', 'material' => 'Cotton', 'occasion' => 'Street', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => false],
            ['name' => 'Indigo Striped Boxy Street Shirt', 'price' => 1399, 'image' => 'images/prod_oxford_shirt.svg', 'material' => 'Cotton', 'occasion' => 'Campus', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
            ['name' => 'Obsidian Camp Collar Resort Shirt', 'price' => 1299, 'image' => 'images/cat_shirts.svg', 'material' => 'Linen', 'occasion' => 'Party', 'is_best_seller' => false, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Charcoal Heavy Corduroy Shacket', 'price' => 1999, 'image' => 'images/prod_flannel_shirt.svg', 'material' => 'Cotton', 'occasion' => 'Street', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
            ['name' => 'Breezy Textured Cuban Shirt', 'price' => 1349, 'image' => 'images/prod_cuban_shirt.svg', 'material' => 'Linen', 'occasion' => 'Campus', 'is_best_seller' => false, 'is_new_arrival' => false, 'is_featured' => false],
        ];

        $hoodies = [
            ['name' => 'Volt Trim 400 GSM Boxy Hoodie', 'price' => 2299, 'image' => 'images/prod_volt_hoodie.svg', 'material' => 'French Terry', 'occasion' => 'Street', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Acid Wash Heavy Zip-Up Hoodie', 'price' => 2499, 'image' => 'images/prod_zip_hoodie.svg', 'material' => 'French Terry', 'occasion' => 'Party', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
            ['name' => 'Washed Charcoal Street Hoodie', 'price' => 1999, 'image' => 'images/cat_hoodies.svg', 'material' => 'French Terry', 'occasion' => 'Campus', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => false],
            ['name' => 'Obsidian Drop-Shoulder Sweatshirt', 'price' => 1799, 'image' => 'images/prod_volt_hoodie.svg', 'material' => 'Cotton', 'occasion' => 'Casual', 'is_best_seller' => false, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Crimson Trim Boxy Zip Hoodie', 'price' => 2399, 'image' => 'images/prod_zip_hoodie.svg', 'material' => 'French Terry', 'occasion' => 'Street', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
        ];

        $cargos = [
            ['name' => 'Jet-Black 6-Pocket Parachute Cargo', 'price' => 1899, 'image' => 'images/prod_baggy_cargo.svg', 'material' => 'Ripstop', 'occasion' => 'Street', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Olive Tactical Wide-Leg Cargo', 'price' => 1999, 'image' => 'images/cat_cargos.svg', 'material' => 'Ripstop', 'occasion' => 'Campus', 'is_best_seller' => true, 'is_new_arrival' => false, 'is_featured' => false],
            ['name' => 'Charcoal Baggy Utility Cargo', 'price' => 1799, 'image' => 'images/prod_baggy_cargo.svg', 'material' => 'Cotton', 'occasion' => 'Casual', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
            ['name' => 'Vintage Washed Wide-Leg Denim', 'price' => 2199, 'image' => 'images/cat_cargos.svg', 'material' => 'Denim', 'occasion' => 'Party', 'is_best_seller' => false, 'is_new_arrival' => false, 'is_featured' => true],
            ['name' => 'Ripstop Drawcord Skate Cargo', 'price' => 1699, 'image' => 'images/prod_baggy_cargo.svg', 'material' => 'Ripstop', 'occasion' => 'Street', 'is_best_seller' => false, 'is_new_arrival' => true, 'is_featured' => false],
        ];

        $this->seedGroup($tees, $teesCat->id, $brand->id);
        $this->seedGroup($shirts, $shirtsCat->id, $brand->id);
        $this->seedGroup($hoodies, $hoodiesCat->id, $brand->id);
        $this->seedGroup($cargos, $cargosCat->id, $brand->id);

        // Seed sample Q&A on first product
        $firstProd = Product::first();
        $firstCust = Customer::first();
        if ($firstProd && $firstCust && ProductQuestion::count() === 0) {
            ProductQuestion::create([
                'product_id' => $firstProd->id,
                'customer_id' => $firstCust->id,
                'question_text' => 'Is this 240 GSM oversized fit true to size or should I size down?',
                'answer_text' => 'It has an intentional drop-shoulder boxy drape. Grab your usual size for a clean oversized look!',
                'replied_by' => 1,
                'is_approved' => true,
            ]);
        }
    }

    private function seedGroup(array $items, int $categoryId, int $brandId): void
    {
        foreach ($items as $item) {
            $slug = Str::slug($item['name']);
            $skuBase = 'JYC-' . strtoupper(Str::random(6));

            $descJson = json_encode([
                'general_desc' => "Engineered by JYC for Gen-Z streetwear culture. Features breathable {$item['material']} construction, clean double-needle stitching, and a relaxed boxy silhouette.",
                'fabric' => $item['material'] . ' (240–400 GSM Pre-Shrunk)',
                'work' => 'Bio-Washed / High-Density Street Finish',
                'size' => 'Boxy Oversized Fit (XS – XXL)',
                'weight' => '420g',
                'dispatch_time' => 'Dispatched in 24 Hours',
                'delivery_time' => '3 to 5 Business Days',
                'whats_included' => "1x {$item['name']}, Matte Black Zip Pouch, JYC Sticker Pack.",
            ]);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'description' => $descJson,
                    'summary' => 'Heavyweight Gen-Z boys streetwear drop.',
                    'material' => $item['material'],
                    'occasion' => $item['occasion'],
                    'category_id' => $categoryId,
                    'brand_id' => $brandId,
                    'sku' => $skuBase,
                    'price' => $item['price'],
                    'is_active' => true,
                    'is_approved' => true,
                    'is_featured' => $item['is_featured'],
                    'is_new_arrival' => $item['is_new_arrival'],
                    'is_best_seller' => $item['is_best_seller'],
                ]
            );

            $galleryCandidates = [$item['image']];
            if ($item['image'] === 'images/prod_acid_tee.jpg' || $item['image'] === 'images/cat_tees.jpg' || $item['image'] === 'images/prod_white_tee.svg') {
                $galleryCandidates = array_merge($galleryCandidates, ['images/cat_tees.jpg', 'images/prod_acid_tee.jpg', 'images/fabric_gsm.jpg']);
            } elseif (str_contains($item['image'], 'shirt')) {
                $galleryCandidates = array_merge($galleryCandidates, ['images/prod_cuban_shirt.svg', 'images/prod_flannel_shirt.svg', 'images/fabric_gsm.jpg']);
            } elseif (str_contains($item['image'], 'hoodie')) {
                $galleryCandidates = array_merge($galleryCandidates, ['images/prod_volt_hoodie.svg', 'images/prod_zip_hoodie.svg', 'images/fabric_gsm.jpg']);
            } else {
                $galleryCandidates = array_merge($galleryCandidates, ['images/prod_baggy_cargo.svg', 'images/cat_cargos.svg', 'images/fabric_gsm.jpg']);
            }
            $galleryCandidates = array_values(array_unique($galleryCandidates));

            $galleryImages = [];
            foreach (array_slice($galleryCandidates, 0, 4) as $gIdx => $gPath) {
                $galleryImages[] = [
                    'path' => $gPath,
                    'sort' => $gIdx,
                    'primary' => ($gIdx === 0),
                ];
            }

            foreach ($galleryImages as $gImg) {
                ProductImage::updateOrCreate(
                    ['product_id' => $product->id, 'file_path' => $gImg['path']],
                    [
                        'type' => 'image',
                        'is_primary' => $gImg['primary'],
                        'sort_order' => $gImg['sort']
                    ]
                );
            }

            $variantMatrix = [
                ['color' => 'Black', 'size' => 'XS'],
                ['color' => 'Black', 'size' => 'S'],
                ['color' => 'Black', 'size' => 'M'],
                ['color' => 'Charcoal', 'size' => 'L'],
                ['color' => 'White', 'size' => 'XL'],
                ['color' => 'Navy', 'size' => 'XXL'],
            ];
            foreach ($variantMatrix as $v) {
                ProductVariant::updateOrCreate(
                    ['product_id' => $product->id, 'color' => $v['color'], 'size' => $v['size']],
                    [
                        'sku' => $product->sku . '-' . strtoupper(substr($v['color'], 0, 3)) . '-' . $v['size'],
                        'price' => $product->price,
                        'fabric' => $item['material'],
                        'stock' => rand(12, 45)
                    ]
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\BridalPackage;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WomenStreetwearSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure existing Men categories & products are cleanly marked 'men'
        Category::whereNull('gender')->update(['gender' => 'men']);
        Product::whereNull('gender')->update(['gender' => 'men']);
        Banner::whereNull('gender')->update(['gender' => 'men']);
        BridalPackage::whereNull('gender')->update(['gender' => 'men']);
        Gallery::whereNull('gender')->update(['gender' => 'men']);

        $womenCats = [
            ['name' => 'Baby & Cropped Tees', 'slug' => 'women-baby-tees', 'description' => 'Ribbed 220 GSM fitted baby tees and cropped street cuts.', 'image' => 'images/women_cat_baby_tees.jpg', 'is_active' => true, 'gender' => 'women'],
            ['name' => 'Oversized Tees', 'slug' => 'women-oversized-tees', 'description' => 'Drop-shoulder 240 GSM washed graphic & boxy tees.', 'image' => 'images/women_prod_tee_red.jpg', 'is_active' => true, 'gender' => 'women'],
            ['name' => 'Shirts & Tops', 'slug' => 'women-tops-shirts', 'description' => 'Boyfriend poplin shirts, corsets, and layered street tops.', 'image' => 'images/women_cat_tops.jpg', 'is_active' => true, 'gender' => 'women'],
            ['name' => 'Cropped Hoodies', 'slug' => 'women-hoodies', 'description' => '380 GSM French terry boxy cropped hoodies & zip-ups.', 'image' => 'images/women_cat_hoodies.jpg', 'is_active' => true, 'gender' => 'women'],
            ['name' => 'Cargos & Bottoms', 'slug' => 'women-cargos', 'description' => 'Wide-leg 6-pocket parachute cargos & side-stripe track pants.', 'image' => 'images/women_cat_cargos.jpg', 'is_active' => true, 'gender' => 'women'],
        ];

        $catMap = [];
        foreach ($womenCats as $cat) {
            $catMap[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $brand = Brand::firstOrCreate(['slug' => 'jyc-lab'], ['name' => 'JYC LAB']);

        $womenProducts = [
            ['cat' => 'women-baby-tees', 'name' => 'Charcoal Ribbed Sculpt Baby Tee', 'price' => 799, 'image' => 'images/women_cat_baby_tees.jpg', 'alt' => 'images/women_prod_tee_pink.jpg', 'material' => 'Cotton', 'occasion' => 'Campus', 'is_best_seller' => true, 'is_featured' => true, 'is_new_arrival' => true],
            ['cat' => 'women-baby-tees', 'name' => 'Blush Fitted Vintage Baby Tee', 'price' => 849, 'image' => 'images/women_prod_tee_pink.jpg', 'alt' => 'images/women_cat_baby_tees.jpg', 'material' => 'Cotton', 'occasion' => 'Casual', 'is_best_seller' => true, 'is_featured' => false, 'is_new_arrival' => true],
            ['cat' => 'women-baby-tees', 'name' => 'Espresso Rib Crop Street Tee', 'price' => 899, 'image' => 'images/women_cat_baby_tees.jpg', 'alt' => 'images/women_prod_tee_red.jpg', 'material' => 'Cotton', 'occasion' => 'Street', 'is_best_seller' => false, 'is_featured' => false, 'is_new_arrival' => true],

            ['cat' => 'women-oversized-tees', 'name' => 'Cherry Acid Drop-Shoulder Tee', 'price' => 1149, 'image' => 'images/women_prod_tee_red.jpg', 'alt' => 'images/women_prod_tee_pink.jpg', 'material' => 'Cotton', 'occasion' => 'Street', 'is_best_seller' => true, 'is_featured' => true, 'is_new_arrival' => true],
            ['cat' => 'women-oversized-tees', 'name' => 'Magenta Volt Boxy Graphic Tee', 'price' => 1199, 'image' => 'images/women_prod_tee_pink.jpg', 'alt' => 'images/women_prod_tee_red.jpg', 'material' => 'Cotton', 'occasion' => 'Party', 'is_best_seller' => true, 'is_featured' => true, 'is_new_arrival' => true],
            ['cat' => 'women-oversized-tees', 'name' => 'Off-White Puff Campus Boxy Tee', 'price' => 999, 'image' => 'images/prod_white_tee.svg', 'alt' => 'images/women_prod_tee_red.jpg', 'material' => 'Cotton', 'occasion' => 'Campus', 'is_best_seller' => false, 'is_featured' => false, 'is_new_arrival' => true],

            ['cat' => 'women-tops-shirts', 'name' => 'Boyfriend Striped Poplin Shirt', 'price' => 1499, 'image' => 'images/women_cat_tops.jpg', 'alt' => 'images/women_cat_baby_tees.jpg', 'material' => 'Linen', 'occasion' => 'Campus', 'is_best_seller' => true, 'is_featured' => true, 'is_new_arrival' => true],
            ['cat' => 'women-tops-shirts', 'name' => 'Resort Breeze Relaxed Overshirt', 'price' => 1399, 'image' => 'images/women_cat_tops.jpg', 'alt' => 'images/women_prod_tee_pink.jpg', 'material' => 'Linen', 'occasion' => 'Casual', 'is_best_seller' => false, 'is_featured' => false, 'is_new_arrival' => true],

            ['cat' => 'women-hoodies', 'name' => 'Dusty Blush Boxy Crop Hoodie', 'price' => 1999, 'image' => 'images/women_cat_hoodies.jpg', 'alt' => 'images/women_cat_baby_tees.jpg', 'material' => 'French Terry', 'occasion' => 'Street', 'is_best_seller' => true, 'is_featured' => true, 'is_new_arrival' => true],
            ['cat' => 'women-hoodies', 'name' => 'Archive Heavy Cropped Fleece Hoodie', 'price' => 2199, 'image' => 'images/women_cat_hoodies.jpg', 'alt' => 'images/women_prod_tee_pink.jpg', 'material' => 'French Terry', 'occasion' => 'Party', 'is_best_seller' => false, 'is_featured' => true, 'is_new_arrival' => false],

            ['cat' => 'women-cargos', 'name' => 'Jet-Black Wide Parachute Cargo', 'price' => 1899, 'image' => 'images/women_cat_cargos.jpg', 'alt' => 'images/women_prod_track_pants.jpg', 'material' => 'Ripstop', 'occasion' => 'Street', 'is_best_seller' => true, 'is_featured' => true, 'is_new_arrival' => true],
            ['cat' => 'women-cargos', 'name' => 'Crimson Stripe Baggy Track Pant', 'price' => 1599, 'image' => 'images/women_prod_track_pants.jpg', 'alt' => 'images/women_cat_cargos.jpg', 'material' => 'French Terry', 'occasion' => 'Campus', 'is_best_seller' => true, 'is_featured' => true, 'is_new_arrival' => true],
            ['cat' => 'women-cargos', 'name' => 'Charcoal Toggle-Hem Street Pant', 'price' => 1749, 'image' => 'images/women_cat_cargos.jpg', 'alt' => 'images/women_prod_track_pants.jpg', 'material' => 'Ripstop', 'occasion' => 'Casual', 'is_best_seller' => false, 'is_featured' => false, 'is_new_arrival' => true],
        ];

        $sizes = ['XS', 'S', 'M', 'L', 'XL'];
        $colors = ['Black', 'Cherry', 'Blush', 'Charcoal', 'White'];

        foreach ($womenProducts as $idx => $item) {
            $slug = 'women-' . Str::slug($item['name']);
            $categoryId = $catMap[$item['cat']]->id;

            $descJson = json_encode([
                'general_desc' => "Engineered by JYC Women Studio for Gen-Z street culture. Features breathable {$item['material']} construction, flattering boxy drape, and zero shrinkage.",
                'fabric' => $item['material'] . ' (220–380 GSM Combed)',
                'work' => 'Enzyme bio-washed finish & reinforced twin seams',
                'size' => 'Boxy Women Fit (XS–XL)',
                'weight' => '0.45 kg',
                'dispatch_time' => '24 Hours Studio Dispatch',
                'delivery_time' => '3-5 Business Days',
            ]);

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'description' => $descJson,
                    'summary' => "JYC Women • {$item['material']} Streetwear",
                    'material' => $item['material'],
                    'occasion' => $item['occasion'],
                    'category_id' => $categoryId,
                    'brand_id' => $brand->id,
                    'sku' => 'JYCW-' . str_pad((string)($idx + 1), 3, '0', STR_PAD_LEFT),
                    'price' => $item['price'],
                    'sale_price' => round($item['price'] * 0.88),
                    'rating' => 4.9,
                    'reviews_count' => 18 + $idx * 3,
                    'is_active' => true,
                    'is_approved' => true,
                    'is_featured' => $item['is_featured'],
                    'is_trending' => true,
                    'is_new_arrival' => $item['is_new_arrival'],
                    'is_best_seller' => $item['is_best_seller'],
                    'gender' => 'women',
                ]
            );

            if ($product->variants()->count() === 0) {
                $c = $colors[$idx % count($colors)];
                foreach ($sizes as $sz) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color' => $c,
                        'size' => $sz,
                        'fabric' => $item['material'],
                        'sku' => $product->sku . '-' . $sz,
                        'stock' => 15,
                        'price' => $item['price'],
                    ]);
                }
            }

            if ($product->images()->count() === 0) {
                $views = [
                    ['file' => $item['image'], 'primary' => true, 'order' => 0],
                    ['file' => $item['alt'], 'primary' => false, 'order' => 1],
                    ['file' => 'images/fabric_gsm.jpg', 'primary' => false, 'order' => 2],
                ];
                foreach ($views as $v) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'file_path' => $v['file'],
                        'type' => 'image',
                        'is_primary' => $v['primary'],
                        'sort_order' => $v['order'],
                    ]);
                }
            }
        }

        // Women Hero Banners
        if (Banner::forGender('women')->count() === 0) {
            Banner::create([
                'title' => 'Easy On Campus // Women',
                'subtitle' => 'Ribbed Baby Tees, Wide Parachute Cargos & Cropped Hoodies',
                'image_path' => 'images/women_hero_studio.jpg',
                'mobile_image_path' => 'images/women_hero_studio.jpg',
                'btn_text' => 'SHOP WOMEN DROPS',
                'btn_link' => '/shop?gender=women',
                'sort_order' => 1,
                'gender' => 'women',
                'is_active' => true,
            ]);
            Banner::create([
                'title' => 'Graphic & Acid Wash Tees',
                'subtitle' => 'Boxy silhouettes crafted in 240 GSM breathable cotton',
                'image_path' => 'images/women_prod_tee_red.jpg',
                'mobile_image_path' => 'images/women_prod_tee_pink.jpg',
                'btn_text' => 'EXPLORE TEES',
                'btn_link' => '/oversized-tees',
                'sort_order' => 2,
                'gender' => 'women',
                'is_active' => true,
            ]);
        }

        // Women Drop Packs
        if (BridalPackage::forGender('women')->count() === 0) {
            BridalPackage::create([
                'name' => 'Women Campus Essentials Pack',
                'slug' => 'women-campus-essentials-pack',
                'price' => 2499,
                'description' => 'Charcoal baby tee + wide-leg parachute cargo + striped overshirt combo.',
                'features' => ['Charcoal Rib Baby Tee', 'Wide Parachute Cargo', 'Save ₹698 Bundle Price'],
                'image' => 'images/women_hero_studio.jpg',
                'gender' => 'women',
                'is_active' => true,
            ]);
            BridalPackage::create([
                'name' => 'Boxy Hoodie & Track Duo',
                'slug' => 'women-boxy-hoodie-track-duo',
                'price' => 3199,
                'description' => 'Dusty blush cropped hoodie paired with crimson stripe baggy track pants.',
                'features' => ['Dusty Blush Crop Hoodie', 'Crimson Stripe Track Pant', 'Priority Dispatch'],
                'image' => 'images/women_cat_hoodies.jpg',
                'gender' => 'women',
                'is_active' => true,
            ]);
        }

        // Women Lookbook Gallery
        if (Gallery::forGender('women')->count() === 0) {
            $lookbook = [
                ['title' => 'Cherry Acid Oversized Fit', 'category' => 'tees', 'image_path' => 'images/women_prod_tee_red.jpg', 'is_video' => false],
                ['title' => 'Charcoal Sculpt Baby Tee', 'category' => 'baby-tees', 'image_path' => 'images/women_cat_baby_tees.jpg', 'is_video' => false],
                ['title' => 'Boyfriend Striped Layered Fit', 'category' => 'tops', 'image_path' => 'images/women_cat_tops.jpg', 'is_video' => false],
                ['title' => 'Dusty Blush Hoodie Reel', 'category' => 'hoodies', 'image_path' => 'images/women_cat_hoodies.jpg', 'is_video' => true],
                ['title' => 'Parachute Cargo Wide-Leg', 'category' => 'cargos', 'image_path' => 'images/women_cat_cargos.jpg', 'is_video' => false],
                ['title' => 'Magenta Boxy Street Check', 'category' => 'tees', 'image_path' => 'images/women_prod_tee_pink.jpg', 'is_video' => false],
            ];
            foreach ($lookbook as $i => $g) {
                Gallery::create([
                    'title' => $g['title'],
                    'category' => $g['category'],
                    'image_path' => $g['image_path'],
                    'is_video' => $g['is_video'],
                    'sort_order' => $i + 1,
                    'gender' => 'women',
                    'is_active' => true,
                ]);
            }
        }
    }
}

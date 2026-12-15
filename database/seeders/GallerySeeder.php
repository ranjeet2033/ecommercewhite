<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        if (Gallery::count() > 0) {
            return;
        }

        $items = [
            [
                'title' => 'Acid Wash 240 GSM Street Fit',
                'category' => 'tees',
                'image_path' => 'images/prod_acid_tee.jpg',
                'is_video' => false,
                'sort_order' => 1,
            ],
            [
                'title' => 'Archive Oversized Tee Look',
                'category' => 'tees',
                'image_path' => 'images/cat_tees.jpg',
                'is_video' => false,
                'sort_order' => 2,
            ],
            [
                'title' => 'Cuban Collar Campus Fit',
                'category' => 'shirts',
                'image_path' => 'images/prod_cuban_shirt.svg',
                'is_video' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Drop 01 Streetwear Reel',
                'category' => 'video',
                'image_path' => 'images/cat_hoodies.svg',
                'video_url' => 'https://www.youtube.com/watch?v=jfKfPfyJRdk',
                'is_video' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Checkered Overshirt Layering',
                'category' => 'shirts',
                'image_path' => 'images/prod_flannel_shirt.svg',
                'is_video' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'Volt 400 GSM Boxy Hoodie',
                'category' => 'hoodies',
                'image_path' => 'images/prod_volt_hoodie.svg',
                'is_video' => false,
                'sort_order' => 6,
            ],
            [
                'title' => '6-Pocket Parachute Cargo Fit',
                'category' => 'cargos',
                'image_path' => 'images/prod_baggy_cargo.svg',
                'is_video' => false,
                'sort_order' => 7,
            ],
            [
                'title' => 'Heavyweight French Terry Macro',
                'category' => 'tees',
                'image_path' => 'images/fabric_gsm.jpg',
                'is_video' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($items as $item) {
            Gallery::create(array_merge($item, ['is_active' => true]));
        }
    }
}

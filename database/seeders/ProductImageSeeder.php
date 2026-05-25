<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttribute;
use App\Models\Category;

class ProductImageSeeder extends Seeder
{
    public function run()
    {
        $fireplaces = Category::where('slug', 'fireplaces')->first();
        $accessories = Category::where('slug', 'accessories')->first();
        $solarWaterHeaters = Category::where('slug', 'solar-water-heaters')->first();

        if (!$fireplaces || !$accessories || !$solarWaterHeaters) {
            $this->command->error('Categories not found. Run AddFireplaceCategorySeeder first.');
            return;
        }

        // FIREPLACES
        $products = [
            [
                'name' => 'Charnwood Island II',
                'slug' => 'charnwood-island-ii',
                'category_id' => $fireplaces->id,
                'image_url' => 'Charnwood-island-II.jpg',
                'short_description' => 'Premium wood-burning fireplace',
            ],
            [
                'name' => 'Nova 4 Glass Fireplace',
                'slug' => 'nova-4-glass',
                'category_id' => $fireplaces->id,
                'image_url' => 'Fireplaces-3-Nova-4-Glass.jpg',
                'short_description' => 'Modern glass-front fireplace',
            ],
            [
                'name' => 'SAfire Braai Combo 1200',
                'slug' => 'safir-braai-combo-1200',
                'category_id' => $fireplaces->id,
                'image_url' => 'SAfire-Affordable-Luxury-Gas-Wood-Braai-Grill-Combo-1200-Stainless-Steel.png',
                'short_description' => 'Gas and wood braai grill combo',
            ],
            [
                'name' => 'SAfire Braai Combo 1500',
                'slug' => 'safir-braai-combo-1500',
                'category_id' => $fireplaces->id,
                'image_url' => 'SAfire-Affordable-Luxury-Gas-Wood-Braai-Grill-Combo-1500-Stainless-Steel.png',
                'short_description' => 'Large gas and wood braai grill combo',
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }

        // SOLAR WATER HEATERS
        $waterHeaters = [
            [
                'name' => 'Deluxe E Solar Water Heater',
                'slug' => 'deluxe-e-solar-water-heater',
                'category_id' => $solarWaterHeaters->id,
                'image_url' => 'Deluxe-E.png',
                'short_description' => 'Deluxe series solar water heater',
            ],
            [
                'name' => 'Parma Solar Water Heater',
                'slug' => 'parma-solar-water-heater',
                'category_id' => $solarWaterHeaters->id,
                'image_url' => 'Parma.png',
                'short_description' => 'Parma series solar water heater',
            ],
            [
                'name' => 'Regina Solar Water Heater',
                'slug' => 'regina-solar-water-heater',
                'category_id' => $solarWaterHeaters->id,
                'image_url' => 'Regina.png',
                'short_description' => 'Regina series solar water heater',
            ],
            [
                'name' => 'Rubin Solar Water Heater',
                'slug' => 'rubin-solar-water-heater',
                'category_id' => $solarWaterHeaters->id,
                'image_url' => 'Rubin.png',
                'short_description' => 'Rubin series solar water heater',
            ],
            [
                'name' => 'Settler C600 Ranch',
                'slug' => 'settler-c600-ranch',
                'category_id' => $solarWaterHeaters->id,
                'image_url' => 'Settler-C600-Ranch-_1-1.jpg',
                'short_description' => 'Settler C600 ranch solar water heater',
            ],
        ];

        foreach ($waterHeaters as $productData) {
            Product::firstOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }

        // ACCESSORIES
        $accessoryProducts = [
            [
                'name' => 'Flue Kit Standard',
                'slug' => 'flue-kit-standard',
                'category_id' => $accessories->id,
                'image_url' => 'Standard-Flue-Kit.jpg',
                'short_description' => 'Standard flue installation kit',
            ],
            [
                'name' => 'Insulated Elbow 90°',
                'slug' => 'insulated-elbow-90',
                'category_id' => $accessories->id,
                'image_url' => 'Insulated-Elbow-90-scaled.webp',
                'short_description' => '90-degree insulated flue elbow',
            ],
            [
                'name' => 'Chimney Kit',
                'slug' => 'chimney-kit',
                'category_id' => $accessories->id,
                'image_url' => 'Chimney-kit.jpeg',
                'short_description' => 'Complete chimney installation kit',
            ],
            [
                'name' => 'Adjustable Bracket',
                'slug' => 'adjustable-bracket',
                'category_id' => $accessories->id,
                'image_url' => 'Adj-Bracket.jpg',
                'short_description' => 'Adjustable mounting bracket',
            ],
        ];

        foreach ($accessoryProducts as $productData) {
            Product::firstOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }

        $this->command->info('Products created successfully!');
    }
}

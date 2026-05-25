<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantAttribute;
use App\Models\Category;
use App\Models\Brand;

class ProductBulkSeeder extends Seeder
{
    public function run()
    {
        // Get categories
        $solarPanels = Category::where('slug', 'solar-panels')->first();
        $inverters = Category::where('slug', 'inverters')->first();
        $batteries = Category::where('slug', 'batteries')->first();
        $fireplaces = Category::where('slug', 'fireplaces')->first();
        $accessories = Category::where('slug', 'accessories')->first();
        $solarWaterHeaters = Category::where('slug', 'solar-water-heaters')->first();

        // SOLAR PANELS
        // Example format - replace with actual products
        /*
        $product = Product::create([
            'name' => 'Canadian Solar 550W Panel',
            'slug' => 'canadian-solar-550w',
            'category_id' => $solarPanels->id,
            'brand_id' => 1,
            'description' => 'High-efficiency monocrystalline solar panel for residential and commercial use.',
            'image_url' => 'products/solar-panels/canadian-solar-550w.jpg',
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => '550W Standard',
            'sku' => 'CS-550W',
        ]);

        ProductVariantAttribute::create([
            'product_variant_id' => $variant->id,
            'key' => 'wattage',
            'value' => '550W',
        ]);

        ProductVariantAttribute::create([
            'product_variant_id' => $variant->id,
            'key' => 'efficiency',
            'value' => '21.3%',
        ]);
        */

        // FIREPLACES
        // Charnwood Island II
        // Image: Charnwood-island-II.jpg
        
        // SAfire Braai Combo 1200
        // Image: SAfire-Affordable-Luxury-Gas-Wood-Braai-Grill-Combo-1200-Stainless-Steel.png
        
        // SAfire Braai Combo 1500
        // Image: SAfire-Affordable-Luxury-Gas-Wood-Braai-Grill-Combo-1500-Stainless-Steel.png

        // ACCESSORIES
        // Flue kits, elbows, endcaps, brackets, chimney kits
        // Images already moved to products/accessories/

        $this->command->info('Seeder template created. Add your products and run: php artisan db:seed --class=ProductBulkSeeder');
    }
}

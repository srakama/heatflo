<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\ProductImage;
use Illuminate\Console\Command;

class FixProductImagePathsCommand extends Command
{
    protected $signature = 'products:fix-image-paths';

    protected $description = 'Normalize product image_url values in the database (Filament upload fixes)';

    public function handle(): int
    {
        $fixed = 0;

        Product::query()->whereNotNull('image_url')->each(function (Product $product) use (&$fixed) {
            $raw = $product->getRawOriginal('image_url');
            $normalized = ProductImage::normalize($raw);

            if ($normalized !== null && $normalized !== $raw) {
                $product->updateQuietly(['image_url' => $normalized]);
                $this->line("Product #{$product->id} ({$product->name}): {$raw} → {$normalized}");
                $fixed++;
            }
        });

        ProductVariant::query()->whereNotNull('image_url')->each(function (ProductVariant $variant) use (&$fixed) {
            $raw = $variant->getRawOriginal('image_url');
            $normalized = ProductImage::normalize($raw);

            if ($normalized !== null && $normalized !== $raw) {
                $variant->updateQuietly(['image_url' => $normalized]);
                $this->line("Variant #{$variant->id}: {$raw} → {$normalized}");
                $fixed++;
            }
        });

        $this->info("Fixed {$fixed} image path(s).");

        return self::SUCCESS;
    }
}

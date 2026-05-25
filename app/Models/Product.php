<?php

namespace App\Models;

use App\Models\Concerns\HasProductImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;
    use HasProductImage;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'short_description',
        'description',
        'image_url',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function compatibilities(): HasMany
    {
        return $this->hasMany(ProductCompatibility::class);
    }

    /**
     * Remove child rows before the product row is deleted.
     * Uses query builder to avoid nested model-event loops
     * that can silently abort Filament/Livewire delete actions.
     * 
     * NOTE: This only works for single model deletes. For bulk deletes,
     * Filament's DeleteBulkAction needs explicit handling.
     */
    protected static function booted(): void
    {
        static::deleting(function (Product $product) {
            $variantIds = $product->variants()->pluck('id');

            if ($variantIds->isNotEmpty()) {
                ProductVariantAttribute::whereIn('product_variant_id', $variantIds)->delete();
                ProductVariant::whereIn('id', $variantIds)->delete();
            }

            $product->compatibilities()->delete();
        });
    }

    /**
     * Bulk delete products and their child records.
     * Call this from Filament's bulk delete action.
     */
    public static function bulkDelete(array $ids): void
    {
        if (empty($ids)) {
            return;
        }

        $products = static::whereIn('id', $ids)->get();

        foreach ($products as $product) {
            // Trigger the deleting event manually
            $variantIds = $product->variants()->pluck('id');

            if ($variantIds->isNotEmpty()) {
                ProductVariantAttribute::whereIn('product_variant_id', $variantIds)->delete();
                ProductVariant::whereIn('id', $variantIds)->delete();
            }

            $product->compatibilities()->delete();
        }

        // Delete the products themselves
        static::whereIn('id', $ids)->delete();
    }
}

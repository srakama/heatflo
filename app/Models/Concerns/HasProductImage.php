<?php

namespace App\Models\Concerns;

use App\Support\ProductImage;
use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasProductImage
{
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => ProductImage::normalize($value),
            set: fn (mixed $value) => ProductImage::normalize($value),
        );
    }

    protected function imagePublicUrl(): Attribute
    {
        return Attribute::get(fn () => ProductImage::url($this->attributes['image_url'] ?? null));
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class ProductImage
{
    /**
     * Normalize image_url from DB / Filament (string, JSON array, or full URL).
     */
    public static function normalize(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            $value = reset($value);
        }

        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (str_starts_with($value, '[')) {
            $decoded = json_decode($value, true);
            if (is_array($decoded) && $decoded !== []) {
                $value = (string) reset($decoded);
            }
        }

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            $path = parse_url($value, PHP_URL_PATH);
            if (is_string($path)) {
                if (str_contains($path, '/disk/public/')) {
                    $value = substr($path, (int) strpos($path, '/disk/public/') + strlen('/disk/public/'));
                } elseif (str_contains($path, '/storage/')) {
                    $value = substr($path, (int) strpos($path, '/storage/') + strlen('/storage/'));
                } else {
                    return $value;
                }
            }
        }

        $value = ltrim(str_replace('\\', '/', $value), '/');

        while (str_starts_with($value, 'products/products/')) {
            $value = substr($value, strlen('products/'));
        }

        if (! str_starts_with($value, 'products/')) {
            $value = 'products/'.$value;
        }

        return $value;
    }

    /**
     * Path relative to the public disk root that exists on disk.
     */
    public static function resolveDiskPath(mixed $imageUrl): ?string
    {
        $normalized = self::normalize($imageUrl);

        if ($normalized === null || filter_var($normalized, FILTER_VALIDATE_URL)) {
            return null;
        }

        $candidates = array_unique(array_filter([
            $normalized,
            str_replace('products/', '', $normalized),
        ]));

        try {
            $disk = Storage::disk('public');

            foreach ($candidates as $candidate) {
                if ($disk->exists($candidate)) {
                    return $candidate;
                }
            }
        } catch (\Throwable) {
            // Disk root missing or not writable on shared hosting.
        }

        return $normalized;
    }

    /**
     * Absolute URL for storefront / admin image tags.
     */
    public static function url(mixed $imageUrl): ?string
    {
        $normalized = self::normalize($imageUrl);

        if ($normalized === null) {
            return null;
        }

        if (filter_var($normalized, FILTER_VALIDATE_URL)) {
            return $normalized;
        }

        $path = self::resolveDiskPath($normalized) ?? $normalized;

        if (Route::has('disk.public')) {
            return route('disk.public', ['path' => $path], absolute: true);
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Value for Filament FileUpload (directory is already "products").
     */
    public static function formState(mixed $imageUrl): ?string
    {
        $normalized = self::normalize($imageUrl);

        if ($normalized === null) {
            return null;
        }

        return str_starts_with($normalized, 'products/')
            ? substr($normalized, strlen('products/'))
            : $normalized;
    }
}

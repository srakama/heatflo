<?php

namespace App\Http\Controllers;

use App\Support\ProductImage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicDiskController extends Controller
{
    /**
     * Serve files from the public disk (product images, etc.).
     */
    public function show(string $path): BinaryFileResponse|Response
    {
        $path = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');

        $resolved = ProductImage::resolveDiskPath($path) ?? ProductImage::resolveDiskPath('products/'.$path);

        if ($resolved === null || ! Storage::disk('public')->exists($resolved)) {
            abort(404);
        }

        $absolutePath = Storage::disk('public')->path($resolved);
        $mime = Storage::disk('public')->mimeType($resolved) ?: 'application/octet-stream';

        // Extended cache for images: 1 week (604800 seconds)
        return response()->file($absolutePath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=604800, immutable',
            'Expires' => gmdate('D, d M Y H:i:s', time() + 604800) . ' GMT',
        ]);
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (filter_var(env('PUBLIC_AT_DOCUMENT_ROOT', false), FILTER_VALIDATE_BOOL)) {
            $this->app->usePublicPath(base_path());
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Product images are served via /disk/public/... (see routes/web.php).
        config([
            'filesystems.disks.public.url' => rtrim(config('app.url'), '/').'/disk/public',
        ]);

        foreach ([
            storage_path('app/public'),
            storage_path('app/public/products'),
            storage_path('app/public/livewire-tmp'),
        ] as $directory) {
            if (! is_dir($directory)) {
                @mkdir($directory, 0775, true);
            }
        }

        view()->share('Storage', Storage::class);

        // Do not point Livewire at /api/livewire/update: the "api" middleware group has no
        // session, so Filament login never persists auth and /admin always 302s to /admin/login.
        // Livewire's default POST /livewire/update uses the "web" middleware (sessions + CSRF).
    }
}

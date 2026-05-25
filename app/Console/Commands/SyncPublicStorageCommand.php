<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SyncPublicStorageCommand extends Command
{
    protected $signature = 'storage:sync-public';

    protected $description = 'Copy product images from public/storage into storage/app/public (cPanel / seeded assets)';

    public function handle(): int
    {
        $sources = array_filter([
            public_path('storage'),
            base_path('storage/storage'),
        ], fn (string $path): bool => is_dir($path));

        if ($sources === []) {
            $this->warn('No public/storage directory found to sync.');

            return self::SUCCESS;
        }

        $target = storage_path('app/public');

        if (! is_dir($target)) {
            File::makeDirectory($target, 0755, true);
        }

        $copied = 0;

        foreach ($sources as $source) {
            $this->line("Syncing from: {$source}");

            foreach (File::allFiles($source) as $file) {
                $relative = $file->getRelativePathname();
                $destination = $target.DIRECTORY_SEPARATOR.$relative;

                if (! is_dir(dirname($destination))) {
                    File::makeDirectory(dirname($destination), 0755, true);
                }

                if (! is_file($destination) || filemtime($file->getPathname()) > filemtime($destination)) {
                    File::copy($file->getPathname(), $destination);
                    $copied++;
                }
            }
        }

        $this->info("Synced {$copied} file(s) into storage/app/public.");

        return self::SUCCESS;
    }
}

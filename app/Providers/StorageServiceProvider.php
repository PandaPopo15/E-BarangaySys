<?php

namespace App\Providers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class StorageServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share barangay settings with all views
        \Illuminate\Support\Facades\View::share(
            'barangaySettings',
            \App\Models\LandingPage::settings()
        );

        // On shared hosting public_html is the web root, not public/.
        // Write files directly into public_html/storage/ so no symlink is needed.
        if (is_dir(base_path('public_html'))) {
            $publicDir = base_path('public_html') . DIRECTORY_SEPARATOR . 'storage';

            // Ensure the directory exists
            if (!is_dir($publicDir)) {
                mkdir($publicDir, 0755, true);
            }

            // Override the 'public' disk root to point directly into public_html/storage
            config(['filesystems.disks.public.root' => $publicDir]);
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Models\File;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupExpiredFiles extends Command
{
    protected $signature = 'files:cleanup';
    protected $description = 'Delete expired or over-downloaded files';

    public function handle()
    {
        $files = File::where('expires_at', '<=', now())
            ->orWhere(function ($query) {
                $query->whereNotNull('max_downloads')
                      ->whereColumn('download_count', '>=', 'max_downloads');
            })->get();

        foreach ($files as $file) {
            Storage::delete($file->path);
            $file->delete();
        }

        $this->info('Cleanup completed: ' . $files->count() . ' files removed.');
    }
}
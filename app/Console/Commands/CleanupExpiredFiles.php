<?php

namespace App\Console\Commands;

use App\Models\File;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CleanupExpiredFiles extends Command
{
    protected $signature = 'files:cleanup';
    protected $description = 'Delete expired or over-downloaded files';

    public function handle()
    {
        $expiredOrOverused = File::where('expires_at', '<=', now())
            ->orWhere(function ($query) {
                $query->whereNotNull('max_downloads')
                      ->where('download_count', '>=', DB::raw('max_downloads'));
            })
            ->get();

        foreach ($expiredOrOverused as $file) {
            Storage::delete($file->path);
            $file->delete();
        }

        $this->info('Удалено файлов: ' . $expiredOrOverused->count());
    }
}

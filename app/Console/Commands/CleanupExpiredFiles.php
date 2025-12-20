<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupExpiredFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    
    protected $signature = 'app:cleanup-expired-files';

    
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expired = File::where('expires_at', '<=', now())
    ->orWhere(function ($q) {
        $q->whereNotNull('max_downloads')
          ->whereColumn('download_count', '>=', 'max_downloads');
    })->get();

foreach ($expired as $file) {
    \Storage::delete($file->path);
    $file->delete();
}
    }
}

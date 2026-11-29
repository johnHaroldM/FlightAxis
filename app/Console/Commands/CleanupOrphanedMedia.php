<?php

namespace App\Console\Commands;

use App\Services\MediaService;
use Illuminate\Console\Command;

class CleanupOrphanedMedia extends Command
{
    protected $signature = 'media:cleanup';
    protected $description = 'Clean up orphaned media files';

    public function handle(MediaService $mediaService)
    {
        $this->info('Starting media cleanup...');
        
        $cleanedCount = $mediaService->cleanupOrphanedFiles();
        
        $this->info("Cleaned up {$cleanedCount} orphaned media files.");
        
        return 0;
    }
}

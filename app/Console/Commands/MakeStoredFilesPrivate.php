<?php

namespace App\Console\Commands;

use App\Support\StoredFiles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * One-time move of invoice PDFs, receipt attachments and expense receipts from the public disk
 * (storage/app/public, which anyone could download as /storage/...) to the private disk, from where
 * they are only served through authorized routes. Paths stay the same, so no database change is
 * needed. Safe to run more than once.
 */
class MakeStoredFilesPrivate extends Command
{
    protected $signature = 'files:make-private {--pretend : Only report what would be moved}';

    protected $description = 'Move invoice PDFs and attachments from public storage to private storage';

    public function handle(): int
    {
        $public = Storage::disk(StoredFiles::LEGACY_PUBLIC_DISK);
        $private = Storage::disk(StoredFiles::DISK);
        $pretend = (bool) $this->option('pretend');
        $conflicts = [];

        foreach (StoredFiles::FOLDERS as $folder) {
            $moved = 0;

            foreach ($public->allFiles($folder) as $relative) {
                if ($private->exists($relative)) {
                    // Already private (e.g. an earlier, interrupted run). Only drop the public copy if identical.
                    if ($private->size($relative) === $public->size($relative)) {
                        $pretend || $public->delete($relative);
                    } else {
                        $conflicts[] = $relative;
                    }
                    continue;
                }

                if (! $pretend) {
                    File::ensureDirectoryExists(dirname($private->path($relative)));

                    if (! @rename($public->path($relative), $private->path($relative))) {
                        $private->writeStream($relative, $public->readStream($relative));
                        $public->delete($relative);
                    }
                }
                $moved++;
            }

            if (! $pretend && $public->exists($folder) && ! $public->allFiles($folder)) {
                $public->deleteDirectory($folder);
            }

            $this->line(sprintf('  %-14s %d file(s) %s', $folder, $moved, $pretend ? 'would be moved' : 'moved'));
        }

        foreach ($conflicts as $relative) {
            $this->warn("  kept both copies of {$relative}: the public and private files differ, check by hand");
        }

        $this->info($pretend ? 'Nothing was changed (--pretend).' : 'Done. These files are no longer reachable at /storage/...');

        return $conflicts ? self::FAILURE : self::SUCCESS;
    }
}

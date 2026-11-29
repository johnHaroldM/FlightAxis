<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Invoice PDFs, receipt attachments and expense receipts.
 *
 * They are kept on the private "local" disk (storage/app/private), which the web server never serves,
 * and reach the browser only through routes that check who is asking. They used to live on the public
 * disk (storage/app/public, served as /storage/...) where anyone could download them; files that are
 * still there are found as a fallback until `php artisan files:make-private` has moved them.
 *
 * Stored paths are kept exactly as before: receipt_files.file_path ("storage/receipts/x.pdf"),
 * receipt_media.receipt_media ("receipt_media/x.jpg") and expense_media.file_path ("expense-media/1/x.jpg").
 */
final class StoredFiles
{
    public const DISK = 'local';

    public const LEGACY_PUBLIC_DISK = 'public';

    /** Folders (relative to the disks' roots) that hold these files. */
    public const FOLDERS = ['receipts', 'receipt_media', 'expense-media'];

    /** "storage/receipts/x.pdf" (how receipt_files stores paths) -> "receipts/x.pdf". */
    public static function relative(?string $path): string
    {
        return ltrim((string) preg_replace('#^/?storage/#', '', (string) $path), '/');
    }

    /** The disk that holds the file: the private one, else the legacy public one; null if missing. */
    public static function diskFor(?string $path): ?string
    {
        $relative = self::relative($path);

        if ($relative === '' || str_contains($relative, '..')) {
            return null;
        }

        foreach ([self::DISK, self::LEGACY_PUBLIC_DISK] as $disk) {
            if (Storage::disk($disk)->exists($relative)) {
                return $disk;
            }
        }

        return null;
    }

    public static function exists(?string $path): bool
    {
        return self::diskFor($path) !== null;
    }

    /** Absolute path on this server (for DomPDF and download responses), or null when the file is missing. */
    public static function absolutePath(?string $path): ?string
    {
        $disk = self::diskFor($path);

        return $disk ? Storage::disk($disk)->path(self::relative($path)) : null;
    }

    /** Where a new file at $relative will be written (on the private disk). */
    public static function newPath(string $relative): string
    {
        return Storage::disk(self::DISK)->path($relative);
    }

    public static function put(string $relative, string $contents): void
    {
        Storage::disk(self::DISK)->put($relative, $contents);
    }

    /** Remove the file wherever it is (private disk and legacy public disk). */
    public static function delete(?string $path): void
    {
        $relative = self::relative($path);

        if ($relative === '' || str_contains($relative, '..')) {
            return;
        }

        foreach ([self::DISK, self::LEGACY_PUBLIC_DISK] as $disk) {
            Storage::disk($disk)->delete($relative);
        }
    }

    /** Send the file to the browser, shown inline or as a download. Authorization is the caller's job. */
    public static function response(?string $path, ?string $name = null, bool $download = false)
    {
        $disk = self::diskFor($path);
        abort_unless($disk !== null, 404);

        $relative = self::relative($path);

        return $download
            ? Storage::disk($disk)->download($relative, $name)
            : Storage::disk($disk)->response($relative, $name);
    }
}

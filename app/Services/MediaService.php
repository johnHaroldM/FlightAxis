<?php
namespace App\Services;

use App\Models\ExpenseMedia;
use App\Models\GeneralExpenses;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Support\StoredFiles;

class MediaService
{
    protected $allowedMimeTypes;
    protected $maxFileSize;
    protected $storagePath;
    protected $maxFilesPerExpense;

    public function __construct()
    {
        $config = config('media.expense_media');
        $this->allowedMimeTypes = $config['allowed_mime_types'];
        $this->maxFileSize = $config['max_file_size'] * 1024; // Convert to bytes
        $this->storagePath = $config['storage_path'];
        $this->maxFilesPerExpense = $config['max_files_per_expense'];
    }

    /**
     * Validate uploaded files
     *
     * @param array $files
     * @param int $existingFileCount
     * @return array
     */
    public function validateFiles(array $files, int $existingFileCount = 0): array
    {
        $errors = [];

        // Check total file count
        $totalFiles = count($files) + $existingFileCount;
        if ($totalFiles > $this->maxFilesPerExpense) {
            $errors[] = "Maximum {$this->maxFilesPerExpense} files allowed per expense.";
            return $errors;
        }

        foreach ($files as $index => $file) {
            if (!$file->isValid()) {
                $errors[] = "File " . ($index + 1) . " is not valid.";
                continue;
            }

            // Check file size
            if ($file->getSize() > $this->maxFileSize) {
                $maxSizeMB = $this->maxFileSize / (1024 * 1024);
                $errors[] = "File '{$file->getClientOriginalName()}' exceeds maximum size of {$maxSizeMB}MB.";
            }

            // Check mime type
            if (!in_array($file->getMimeType(), $this->allowedMimeTypes)) {
                $errors[] = "File '{$file->getClientOriginalName()}' has an unsupported file type.";
            }

            // Check file extension
            $extension = strtolower($file->getClientOriginalExtension());
            $allowedExtensions = config('media.expense_media.allowed_extensions');
            if (!in_array($extension, $allowedExtensions)) {
                $errors[] = "File '{$file->getClientOriginalName()}' has an unsupported extension.";
            }
        }

        return $errors;
    }

    /**
     * Store uploaded files
     *
     * @param array $files
     * @param GeneralExpenses $expense
     * @return array
     */
    public function storeFiles(array $files, GeneralExpenses $expense): array
    {
        $storedFiles = [];
        $userId = $expense->user_id;

        foreach ($files as $file) {
            if ($file->isValid()) {
                $filename = $this->generateUniqueFilename($file);
                $filePath = $file->storeAs(
                    $this->storagePath . '/' . $userId,
                    $filename,
                    StoredFiles::DISK // private; served only through the owner-checked expense media routes
                );

                if ($filePath) {
                    $media = ExpenseMedia::create([
                        'expense_id' => $expense->id,
                        'filename' => $filename,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'file_path' => $filePath,
                    ]);

                    $storedFiles[] = $media;
                }
            }
        }

        return $storedFiles;
    }

    /**
     * Delete media file
     *
     * @param ExpenseMedia $media
     * @return bool
     */
    public function deleteFile(ExpenseMedia $media): bool
    {
        try {
            // Delete file from storage (private disk, or the legacy public one)
            StoredFiles::delete($media->file_path);

            // Delete database record
            $media->delete();

            return true;
        } catch (Exception $e) {
            Log::error('Failed to delete media file: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate unique filename
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string
     */
    private function generateUniqueFilename($file): string
    {
        $extension = $file->extension(); // from the file's real content, not the client-supplied name
        $timestamp = time();
        $random = uniqid();
        
        return "{$timestamp}_{$random}.{$extension}";
    }

    /**
     * Get human readable file size
     *
     * @param int $bytes
     * @return string
     */
    public static function formatFileSize(int $bytes): string
    {
        if ($bytes === 0) return '0 Bytes';
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $k = 1024;
        $i = floor(log($bytes) / log($k));
        
        return round($bytes / pow($k, $i), 2) . ' ' . $units[$i];
    }

    /**
     * Clean up orphaned media files (files without associated expenses)
     *
     * @return int Number of files cleaned up
     */
    public function cleanupOrphanedFiles(): int
    {
        $orphanedMedia = ExpenseMedia::whereDoesntHave('expense')->get();
        $cleanedCount = 0;

        foreach ($orphanedMedia as $media) {
            if ($this->deleteFile($media)) {
                $cleanedCount++;
            }
        }

        return $cleanedCount;
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\ReceiptFile;
use App\Models\ReceiptMedia;
use App\Support\InvoiceAccess;
use App\Support\StoredFiles;
use Illuminate\Http\Request;

/**
 * Serves invoice PDFs and receipt attachments from private storage, only to admins and the
 * invoice's owner. (They used to be plain files under /storage/... that anyone could download.)
 */
class StoredFileController extends Controller
{
    public function invoicePdf(Request $request, int $receiptFile)
    {
        $file = ReceiptFile::withTrashed()->findOrFail($receiptFile);
        abort_unless(InvoiceAccess::receipt($request->user(), $file->receipt_id), 403);

        return StoredFiles::response($file->file_path, basename((string) $file->file_path), $request->boolean('download'));
    }

    public function receiptMedia(Request $request, int $receiptMedia)
    {
        $media = ReceiptMedia::withTrashed()->findOrFail($receiptMedia);
        abort_unless(InvoiceAccess::receipt($request->user(), $media->receipt_id), 403);

        return StoredFiles::response($media->receipt_media, basename((string) $media->receipt_media), $request->boolean('download'));
    }
}

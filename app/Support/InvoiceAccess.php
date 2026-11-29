<?php

namespace App\Support;

use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\User;

/**
 * Who may see or change an invoice: admins may act on any invoice, everyone else only on invoices
 * they created. Receipts, their PDFs and attachments follow the invoice they belong to.
 */
final class InvoiceAccess
{
    public static function invoice(?User $user, ?Invoice $invoice): bool
    {
        if (! $user) {
            return false;
        }

        return $user->isAdmin() || ($invoice && (int) $invoice->user_id === (int) $user->id);
    }

    public static function receipt(?User $user, $receiptId): bool
    {
        $invoiceId = Receipt::withTrashed()->whereKey($receiptId)->value('invoice_id');

        return self::invoice($user, $invoiceId ? Invoice::withTrashed()->find($invoiceId) : null);
    }
}

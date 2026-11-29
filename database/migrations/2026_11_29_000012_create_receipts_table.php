<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->integer('invoice_id');
            $table->string('trip_reference')->nullable();
            $table->string('operator')->nullable();
            $table->string('aircraft_type')->nullable();
            $table->string('aircraft_registry')->nullable();
            $table->text('remarks')->nullable();
            $table->string('payment_terms')->nullable();
            $table->decimal('grand_total', 15, 2)->nullable();
            $table->dateTime('created_at')->nullable()->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('deleted_at')->nullable();
            $table->integer('client_id')->nullable();
            $table->string('currency', 45)->nullable();
            $table->unsignedInteger('bank_account_id')->nullable();
            $table->decimal('subtotal', 15, 2)->nullable()->default(0);
            $table->boolean('include_vat')->nullable()->default(false);
            $table->decimal('vat_amount', 15, 2)->nullable()->default(0);

            $table->index('invoice_id', 'fk_receipts_invoice');
            $table->index('client_id', 'fk_receipts_client_idx');
            $table->index('bank_account_id', 'fk_bank_account');
            $table->foreign('bank_account_id', 'fk_bank_account')->references('id')->on('bank_accounts')->nullOnDelete();
            $table->foreign('client_id', 'fk_receipts_client')->references('id')->on('client')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('invoice_id', 'fk_receipts_invoice')->references('id')->on('invoices')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->string('invoice_no', 45)->nullable();
            $table->timestamp('date_issued')->nullable();
            $table->string('currency', 45)->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->enum('status', ['Done', 'Offset', 'Revised', 'Billed', 'Cancelled'])->nullable();
            $table->integer('client_id')->nullable();
            $table->string('description')->nullable();
            // expenses / revenue are text columns in production (values are numeric strings).
            $table->string('expenses', 45)->nullable();
            $table->string('revenue', 45)->nullable();
            $table->unsignedInteger('user_id');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->softDeletes();
            $table->date('gross_month')->nullable();
            $table->text('special_mention')->nullable();
            $table->integer('company_address_id')->nullable();
            $table->decimal('subtotal', 15, 2)->nullable()->default(0);
            $table->boolean('include_vat')->nullable()->default(false);
            $table->decimal('vat_amount', 15, 2)->nullable()->default(0);

            $table->index('client_id', 'client_id_fk_1_idx');
            $table->index('user_id', 'user_id_fk_1');
            $table->index('company_address_id', 'fk_company_address');
            $table->foreign('client_id', 'client_id_fk_1')->references('id')->on('client')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('company_address_id', 'fk_company_address')->references('id')->on('company_addresses')->nullOnDelete();
            $table->foreign('user_id', 'user_id_fk_1')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};

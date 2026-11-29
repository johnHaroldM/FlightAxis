<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipt_items', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->integer('receipt_id');
            $table->string('description')->nullable();
            $table->string('currency', 10)->nullable();
            $table->decimal('unit_price', 15, 2)->nullable();
            $table->integer('quantity')->nullable();
            $table->decimal('rate', 10, 2)->nullable();
            $table->dateTime('created_at')->nullable()->useCurrent();
            $table->dateTime('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            $table->dateTime('deleted_at')->nullable();
            $table->tinyInteger('active_flag')->nullable();

            $table->index('receipt_id', 'fk_receipt_items_receipt');
            $table->foreign('receipt_id', 'fk_receipt_items_receipt')->references('id')->on('receipts')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipt_items');
    }
};

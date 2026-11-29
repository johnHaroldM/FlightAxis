<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipt_files', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->integer('receipt_id')->nullable();
            $table->string('file_path')->nullable();
            // Production stores these timestamps as text; kept identical here.
            $table->string('created_at', 45)->nullable();
            $table->string('updated_at', 45)->nullable();
            $table->string('deleted_at', 45)->nullable();

            $table->index('receipt_id', 'fk_files_receipt_idx');
            $table->foreign('receipt_id', 'fk_files_receipt')->references('id')->on('receipts')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipt_files');
    }
};

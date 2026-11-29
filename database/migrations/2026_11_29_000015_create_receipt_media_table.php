<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipt_media', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->text('receipt_media')->nullable();
            $table->timestamps();
            $table->integer('receipt_id')->nullable();
            $table->softDeletes();
            $table->text('description')->nullable();

            $table->index('receipt_id', 'fk_media_receipt_idx');
            $table->foreign('receipt_id', 'fk_media_receipt')->references('id')->on('receipts')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipt_media');
    }
};

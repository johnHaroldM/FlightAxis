<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currency_conversions', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->id();
            // Polymorphic owner (CurrencyConversion::convertible); declared by hand to keep production's column order.
            $table->unsignedBigInteger('convertible_id');
            $table->string('convertible_type');
            $table->string('from_currency', 10);
            $table->decimal('original_amount', 15, 2);
            $table->string('to_currency', 10);
            $table->decimal('converted_amount', 15, 2);
            $table->decimal('exchange_rate', 15, 6);
            $table->timestamp('converted_at')->useCurrent()->useCurrentOnUpdate();
            $table->timestamps();

            $table->index(['convertible_id', 'convertible_type'], 'convertible_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currency_conversions');
    }
};

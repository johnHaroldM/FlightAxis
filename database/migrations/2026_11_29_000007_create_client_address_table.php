<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_address', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->string('building_no', 45)->nullable();
            $table->string('street', 45)->nullable();
            $table->string('city', 45)->nullable();
            $table->string('region', 45)->nullable();
            $table->string('postal_code', 45)->nullable();
            $table->string('country', 45)->nullable();
            $table->integer('client_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('client_id', 'client_id_fk_address_idx');
            $table->foreign('client_id', 'client_id_fk_address')->references('id')->on('client')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_address');
    }
};

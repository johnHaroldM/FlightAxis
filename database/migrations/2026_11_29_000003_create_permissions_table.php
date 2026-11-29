<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->string('name', 100);
            $table->string('description', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('name', 'name_UNIQUE');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};

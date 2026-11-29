<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('name');
            $table->string('route')->nullable();
            $table->string('permission_name')->nullable();
            $table->unsignedInteger('parent_id')->nullable();
            $table->integer('order')->nullable()->default(0);
            $table->timestamps();

            $table->index('permission_name', 'permission_name');
            $table->index('parent_id', 'parent_id');
            // References the permission by name (a string key), as in production.
            $table->foreign('permission_name', 'menu_items_ibfk_1')->references('name')->on('permissions')->nullOnDelete()->cascadeOnUpdate();
            $table->foreign('parent_id', 'menu_items_ibfk_2')->references('id')->on('menu_items')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permission', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('role_id');
            $table->integer('permission_id');

            $table->primary(['role_id', 'permission_id']);
            $table->index('permission_id', 'permission_id');
            $table->foreign('role_id', 'role_permission_ibfk_1')->references('id')->on('roles')->cascadeOnDelete();
            $table->foreign('permission_id', 'role_permission_ibfk_2')->references('id')->on('permissions')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permission');
    }
};

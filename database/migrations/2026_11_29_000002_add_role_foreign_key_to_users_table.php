<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // users is created by the first migration, before roles exists, so its role foreign key comes here.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('role_id', 'users_ibfk_1')->references('id')->on('roles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_ibfk_1');
        });
    }
};

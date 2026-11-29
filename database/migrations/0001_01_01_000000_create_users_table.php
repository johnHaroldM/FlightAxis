<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mirrors the production table. Its key is INT UNSIGNED (not BIGINT) because every
        // user_id / created_by / assigned_to column in the other tables references it.
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('username')->nullable();
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->integer('role_id')->nullable(); // foreign key added once roles exists (2026_11_29_000002)
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('deactivated_at')->nullable();
            $table->unsignedInteger('deactivated_by')->nullable();

            $table->unique('email', 'users_email_unique');
            $table->unique('username', 'username');
            $table->index('role_id', 'role_id');
            $table->index('deactivated_by', 'users_deactivated_by_foreign');
            $table->foreign('deactivated_by', 'users_deactivated_by_foreign')->references('id')->on('users')->nullOnDelete();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('general_expenses', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->unsignedInteger('user_id');
            $table->string('description')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('category', 100)->nullable();
            $table->date('date');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Production calls this index "user_id". SQLite (the test database) needs index names that are
            // unique across the whole database, and email_verification_otps already has one by that name.
            $table->index('user_id', Schema::getConnection()->getDriverName() === 'sqlite' ? 'general_expenses_user_id_index' : 'user_id');
            $table->foreign('user_id', 'general_expenses_ibfk_1')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('general_expenses');
    }
};

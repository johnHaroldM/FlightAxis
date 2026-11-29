<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The table name is singular ("client") in production; the Client model sets $table accordingly.
        Schema::create('client', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->string('client_name', 45)->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('created_at')->nullable();
            // Production stores the soft-delete timestamp as text; kept identical here.
            $table->string('deleted_at', 45)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client');
    }
};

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
        Schema::create('import_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->string('filename');
            $table->string('status', 50);
            $table->unsignedTinyInteger('progress_percentage')->nullable()->default(0);
            $table->text('current_message')->nullable();
            $table->unsignedInteger('success_count')->nullable()->default(0);
            $table->unsignedInteger('error_count')->nullable()->default(0);
            $table->json('sheet_results')->nullable();
            $table->json('errors')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();

            $table->index('user_id', 'fk_user');
            $table->foreign('user_id', 'fk_user')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('import_progress');
    }
};

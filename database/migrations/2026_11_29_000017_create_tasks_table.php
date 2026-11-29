<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->increments('id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['Pending', 'In Progress', 'Completed', 'Cancelled'])->nullable()->default('Pending');
            $table->unsignedInteger('assigned_to')->nullable();
            $table->unsignedInteger('created_by');
            $table->timestamps();
            $table->date('due_date')->nullable();
            $table->enum('priority', ['Low', 'Medium', 'High'])->nullable()->default('Medium');
            $table->softDeletes();

            $table->index('assigned_to', 'fk_tasks_assigned_to');
            $table->index('created_by', 'fk_tasks_created_by');
            $table->foreign('assigned_to', 'fk_tasks_assigned_to')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by', 'fk_tasks_created_by')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_invoice', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->integer('id', true);
            $table->unsignedInteger('task_id');
            $table->integer('invoice_id');
            $table->timestamps();

            $table->index('task_id', 'fk_task_invoice_task');
            $table->index('invoice_id', 'fk_task_invoice_invoice');
            $table->foreign('invoice_id', 'fk_task_invoice_invoice')->references('id')->on('invoices')->cascadeOnDelete();
            $table->foreign('task_id', 'fk_task_invoice_task')->references('id')->on('tasks')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_invoice');
    }
};

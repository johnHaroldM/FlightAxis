<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Deleting a user, or permanently deleting a client, used to cascade into their invoices (and with them
 * the receipts, PDFs and attachments) and the user's expenses. Those are business records, so the
 * database now refuses such a delete instead; the app checks first and tells the admin to deactivate
 * the user (or keep the client archived) instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->setDeleteRule('restrictOnDelete');
    }

    public function down(): void
    {
        $this->setDeleteRule('cascadeOnDelete');
    }

    private function setDeleteRule(string $rule): void
    {
        Schema::table('invoices', function (Blueprint $table) use ($rule) {
            $this->dropForeign($table, 'user_id_fk_1', 'user_id');
            $this->dropForeign($table, 'client_id_fk_1', 'client_id');
            $table->foreign('user_id', 'user_id_fk_1')->references('id')->on('users')->{$rule}()->cascadeOnUpdate();
            $table->foreign('client_id', 'client_id_fk_1')->references('id')->on('client')->{$rule}()->cascadeOnUpdate();
        });

        Schema::table('receipts', function (Blueprint $table) use ($rule) {
            $this->dropForeign($table, 'fk_receipts_client', 'client_id');
            $table->foreign('client_id', 'fk_receipts_client')->references('id')->on('client')->{$rule}()->cascadeOnUpdate();
        });

        Schema::table('general_expenses', function (Blueprint $table) use ($rule) {
            $this->dropForeign($table, 'general_expenses_ibfk_1', 'user_id');
            $table->foreign('user_id', 'general_expenses_ibfk_1')->references('id')->on('users')->{$rule}();
        });
    }

    // MySQL drops these foreign keys by their (custom) names; SQLite, used by the tests, only by column.
    private function dropForeign(Blueprint $table, string $name, string $column): void
    {
        Schema::getConnection()->getDriverName() === 'sqlite'
            ? $table->dropForeign([$column])
            : $table->dropForeign($name);
    }
};

<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Invoices and expenses are business records: deleting a user or a client must never take them along. */
class RecordRetentionTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $roleId = DB::table('roles')->where('name', $role)->value('id') ?? DB::table('roles')->insertGetId(['name' => $role]);

        return User::factory()->create(['role_id' => $roleId]);
    }

    private function invoiceFor(User $owner, ?Client $client = null): Invoice
    {
        return Invoice::create([
            'invoice_no' => 'T-' . uniqid(), 'user_id' => $owner->id, 'client_id' => $client?->id,
            'status' => 'Billed', 'amount' => 100, 'currency' => 'USD', 'date_issued' => now(),
        ]);
    }

    public function test_users_who_own_invoices_are_not_deleted(): void
    {
        $owner = $this->userWithRole('employee');
        $invoice = $this->invoiceFor($owner);

        $this->actingAs($this->userWithRole('admin'))
            ->delete("/users/{$owner->id}")
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');

        $this->assertModelExists($owner);
        $this->assertModelExists($invoice);
    }

    public function test_users_without_business_records_can_still_be_deleted(): void
    {
        $user = $this->userWithRole('employee');

        $this->actingAs($this->userWithRole('admin'))->delete("/users/{$user->id}")->assertSessionHas('success');

        $this->assertModelMissing($user);
    }

    public function test_accounts_with_invoices_cannot_delete_themselves(): void
    {
        $owner = $this->userWithRole('employee');
        $this->invoiceFor($owner);

        $this->actingAs($owner)
            ->delete('/profile', ['password' => 'password'])
            ->assertSessionHasErrorsIn('userDeletion', 'password');

        $this->assertModelExists($owner);
    }

    public function test_clients_whose_invoices_are_in_the_trash_are_not_permanently_deleted(): void
    {
        $client = Client::create(['client_name' => 'Trashed Client']);
        $invoice = $this->invoiceFor($this->userWithRole('employee'), $client);
        $invoice->delete();
        $client->delete();

        $this->actingAs($this->userWithRole('admin'))
            ->delete("/clients/trashed/{$client->id}")
            ->assertSessionHas('error');

        $this->assertNotNull(Client::withTrashed()->find($client->id));
        $this->assertNotNull(Invoice::withTrashed()->find($invoice->id));
    }

    public function test_the_database_itself_refuses_to_delete_a_user_who_owns_invoices(): void
    {
        $owner = $this->userWithRole('employee');
        $this->invoiceFor($owner);

        $this->expectException(QueryException::class);
        $owner->delete();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Who may do what. Employees work on their own invoices only; clients, company bank accounts
 * and company-wide figures are for admins (the same split the sidebar shows).
 */
class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $roleId = DB::table('roles')->where('name', $role)->value('id') ?? DB::table('roles')->insertGetId(['name' => $role]);

        return User::factory()->create(['role_id' => $roleId]);
    }

    private function invoiceOwnedBy(User $owner): Invoice
    {
        return Invoice::create([
            'invoice_no' => 'T-' . uniqid(),
            'user_id' => $owner->id,
            'status' => 'Billed',
            'amount' => 100,
            'currency' => 'USD',
            'date_issued' => now(),
        ]);
    }

    public function test_employees_cannot_change_or_delete_other_peoples_invoices(): void
    {
        $someoneElse = $this->invoiceOwnedBy($this->userWithRole('employee'));

        $this->actingAs($this->userWithRole('employee'));

        $this->putJson("/invoices/{$someoneElse->id}/status", ['status' => 'Cancelled'])->assertForbidden();
        $this->deleteJson("/invoices/{$someoneElse->id}")->assertForbidden();
        $this->get("/invoices/pdf/{$someoneElse->id}")->assertForbidden();
        $this->postJson('/invoices/bulk-delete', ['invoice_ids' => [$someoneElse->id]])->assertNotFound();

        $someoneElse->refresh();
        $this->assertSame('Billed', $someoneElse->status);
        $this->assertFalse($someoneElse->trashed());
    }

    public function test_employees_can_manage_their_own_invoices(): void
    {
        $employee = $this->userWithRole('employee');
        $own = $this->invoiceOwnedBy($employee);

        $this->actingAs($employee);

        $this->putJson("/invoices/{$own->id}/status", ['status' => 'Done'])->assertOk();
        $this->assertSame('Done', $own->refresh()->status);

        $this->deleteJson("/invoices/{$own->id}")->assertOk();
        $this->assertTrue($own->refresh()->trashed());
    }

    public function test_admin_areas_are_closed_to_employees(): void
    {
        $this->actingAs($this->userWithRole('employee'));

        foreach (['/bank-accounts', '/clients', '/dashboard/all', '/services-breakdown'] as $uri) {
            $this->get($uri)->assertRedirect('/');
        }
    }

    public function test_admins_keep_access_to_admin_areas_and_all_invoices(): void
    {
        $someoneElse = $this->invoiceOwnedBy($this->userWithRole('employee'));

        $this->actingAs($this->userWithRole('admin'));

        $this->get('/bank-accounts')->assertOk();
        $this->putJson("/invoices/{$someoneElse->id}/status", ['status' => 'Done'])->assertOk();
        $this->assertSame('Done', $someoneElse->refresh()->status);
    }
}

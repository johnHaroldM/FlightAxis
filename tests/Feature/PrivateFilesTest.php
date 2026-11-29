<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\ReceiptFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Invoice PDFs and attachments are private files, served only to admins and the invoice's owner
 * (they used to sit on the public disk, downloadable by anyone at /storage/...).
 */
class PrivateFilesTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $roleId = DB::table('roles')->where('name', $role)->value('id') ?? DB::table('roles')->insertGetId(['name' => $role]);

        return User::factory()->create(['role_id' => $roleId]);
    }

    private function invoicePdfFor(User $owner, string $disk = 'local'): ReceiptFile
    {
        $invoice = Invoice::create(['invoice_no' => 'F0012099', 'user_id' => $owner->id, 'status' => 'Billed',
            'amount' => 100, 'currency' => 'USD', 'date_issued' => now()]);
        $receipt = Receipt::create(['invoice_id' => $invoice->id]);
        Storage::disk($disk)->put('receipts/F0012099_ver_1.pdf', '%PDF-1.4 test');

        return ReceiptFile::create(['receipt_id' => $receipt->id, 'file_path' => 'storage/receipts/F0012099_ver_1.pdf']);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
    }

    public function test_the_owner_and_admins_can_open_an_invoice_pdf(): void
    {
        $owner = $this->userWithRole('employee');
        $pdf = $this->invoicePdfFor($owner);

        $this->actingAs($owner)->get(route('files.invoice-pdf', $pdf))
            ->assertOk()->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($this->userWithRole('admin'))->get(route('files.invoice-pdf', ['receiptFile' => $pdf, 'download' => 1]))
            ->assertOk()->assertDownload('F0012099_ver_1.pdf');
    }

    public function test_other_users_and_guests_cannot(): void
    {
        $pdf = $this->invoicePdfFor($this->userWithRole('employee'));

        $this->get(route('files.invoice-pdf', $pdf))->assertRedirect(route('login'));
        $this->actingAs($this->userWithRole('employee'))->get(route('files.invoice-pdf', $pdf))->assertForbidden();
    }

    public function test_files_not_yet_moved_out_of_public_storage_are_still_served_through_the_checked_route(): void
    {
        $owner = $this->userWithRole('employee');
        $pdf = $this->invoicePdfFor($owner, 'public');

        $this->actingAs($owner)->get(route('files.invoice-pdf', $pdf))->assertOk();
    }

    public function test_the_move_command_takes_files_out_of_public_storage(): void
    {
        Storage::disk('public')->put('receipts/a.pdf', '%PDF a');
        Storage::disk('public')->put('receipt_media/b.jpg', 'jpg');

        $this->artisan('files:make-private')->assertSuccessful();

        Storage::disk('public')->assertMissing(['receipts/a.pdf', 'receipt_media/b.jpg']);
        Storage::disk('local')->assertExists(['receipts/a.pdf', 'receipt_media/b.jpg']);
    }
}

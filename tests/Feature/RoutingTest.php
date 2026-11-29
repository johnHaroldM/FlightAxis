<?php

namespace Tests\Feature;

use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\UserUpdateRoleController;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RoutingTest extends TestCase
{
    public function test_route_names_are_unique(): void
    {
        // Duplicate names break `php artisan route:cache`, and which route wins a duplicate name
        // changed between Laravel 12 releases (last-registered before, first-registered now).
        $names = collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => $route->getName())
            ->filter();

        $duplicates = $names->duplicates()->unique()->values()->all();

        $this->assertSame([], $duplicates, 'Duplicate route names: ' . implode(', ', $duplicates));
    }

    public function test_navigation_links_point_at_the_intended_pages(): void
    {
        $createInvoice = Route::getRoutes()->getByName('invoices.createNew');
        $this->assertContains('GET', $createInvoice->methods(), 'The "Create Invoice" link must be a GET route.');
        $this->assertSame(InvoicesController::class . '@createNew', $createInvoice->getActionName());

        $manageUsers = Route::getRoutes()->getByName('users.index');
        $this->assertSame(UserUpdateRoleController::class . '@index', $manageUsers->getActionName());
    }

    public function test_guests_are_sent_to_login_from_internal_endpoints(): void
    {
        foreach (['/tasks', '/load-invoice-modal', '/create/invoice/1'] as $uri) {
            $this->get($uri)->assertRedirect(route('login'));
        }
    }
}

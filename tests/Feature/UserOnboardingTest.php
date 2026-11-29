<?php

namespace Tests\Feature;

use App\Mail\UserCredentials;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** New accounts get a "set your password" link by email; no password is ever emailed. */
class UserOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_user_sets_their_own_password_from_the_welcome_email(): void
    {
        Mail::fake();
        $adminRole = DB::table('roles')->insertGetId(['name' => 'admin']);
        $employeeRole = DB::table('roles')->insertGetId(['name' => 'employee']);

        $this->actingAs(User::factory()->create(['role_id' => $adminRole]))
            ->post('/users', ['name' => 'New Person', 'username' => 'new_person', 'email' => 'new@example.com', 'role_id' => $employeeRole])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $url = null;
        Mail::assertSent(UserCredentials::class, function (UserCredentials $mail) use (&$url) {
            $url = $mail->setPasswordUrl;
            $html = $mail->render();

            return $mail->hasTo('new@example.com')
                && str_contains($url, '/reset-password/')
                && str_contains($html, e($url))
                && ! str_contains($html, 'Password:');
        });

        // The link lets them choose a password, then sign in with it.
        auth()->logout();
        $token = basename(parse_url($url, PHP_URL_PATH));
        $this->post('/reset-password', ['token' => $token, 'email' => 'new@example.com',
            'password' => 'A-new-passw0rd!', 'password_confirmation' => 'A-new-passw0rd!'])
            ->assertSessionHasNoErrors();

        $this->post('/login', ['login' => 'new_person', 'password' => 'A-new-passw0rd!']);
        $this->assertAuthenticatedAs(User::where('email', 'new@example.com')->first());
    }
}

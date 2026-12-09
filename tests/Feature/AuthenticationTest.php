<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_password_reset_flow_is_removed_from_login(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Lupa password?');

        foreach (['password.request', 'password.email', 'password.reset', 'password.update'] as $routeName) {
            $this->assertFalse(Route::has($routeName));
        }
    }

    public function test_login_and_registration_forms_include_password_visibility_controls(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-label="Tampilkan password"', false);

        $registration = $this->get('/register')->assertOk();
        $this->assertSame(2, substr_count($registration->getContent(), 'aria-controls='));
    }

    public function test_login_normalizes_email_and_redirects_after_successful_authentication(): void
    {
        $this->withIsolatedMySql(function () {
            $user=User::create(['name'=>'Login Test','email'=>'login-test-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            $response=$this->post('/login',['email'=>'  '.strtoupper($user->email).' ','password'=>'ValidPassword123!']);
            $response->assertRedirect(route('dashboard'));
            $this->assertAuthenticatedAs($user);
        });
    }

    public function test_login_reports_invalid_credentials_without_authenticating(): void
    {
        $this->withIsolatedMySql(function () {
            $user=User::create(['name'=>'Login Test','email'=>'login-test-'.uniqid().'@example.test','password'=>'ValidPassword123!']);
            $response=$this->from('/login')->post('/login',['email'=>$user->email,'password'=>'WrongPassword123!']);
            $response->assertRedirect('/login');
            $response->assertSessionHasErrors('email');
            $this->assertGuest();
        });
    }

    public function test_user_can_register_and_log_in_without_email_verification(): void
    {
        $this->withIsolatedMySql(function () {
            $password = 'ValidPassword123!';
            $this->post('/register', [
                'name' => 'Local Login Test',
                'email' => 'omar@gmail.com',
                'password' => $password,
                'password_confirmation' => $password,
            ])->assertRedirect(route('onboarding'));
            $this->assertAuthenticated();

            $this->post(route('logout'))->assertRedirect(route('login'));
            $this->assertGuest();

            $this->post('/login', [
                'email' => 'omar@gmail.com',
                'password' => $password,
            ])->assertRedirect(route('dashboard'));
            $this->assertAuthenticated();
        });
    }

    public function test_user_password_cast_stores_a_verifiable_hash(): void
    {
        $user=new User(['password'=>'ValidPassword123!']);

        $this->assertNotSame('ValidPassword123!',$user->password);
        $this->assertTrue(Hash::check('ValidPassword123!',$user->password));
    }

    private function withIsolatedMySql(callable $test): void
    {
        if (config('database.default')!=='mysql') {
            $this->markTestSkipped('Authentication integration tests require the migrated MySQL database.');
        }

        DB::beginTransaction();
        try {
            $test();
        } finally {
            DB::rollBack();
        }
    }
}

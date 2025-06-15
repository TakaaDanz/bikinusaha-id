<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_branch_can_login_successfully()
    {
        $role = Role::where('name' , ['admin_panel', 'distributor'])->first();
        $user = User::factory()->create([
            'name' => 'admin@example.com',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'role_id' => $role->id,
        ]);

        $response = $this->post('/authentications/store', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);
        $response->assertRedirect(route('dashboard.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_non_admin_cannot_access_dashboard()
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
            'role_id' => 2
        ]);
        $user->role = (object) ['name' => 'user'];
        $response = $this->post('/authentications/store', [
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);
        $response->assertRedirect();
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials()
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/authentications/store', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect();
        $this->assertGuest();
    }

    public function test_login_fails_when_email_does_not_exist()
    {
        $response = $this->post('/authentications/store', [
            'email' => 'nonexistent@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertGuest();
    }
}

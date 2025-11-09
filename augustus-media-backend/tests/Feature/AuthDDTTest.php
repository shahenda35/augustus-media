<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthDDTTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @dataProvider userRolesProvider
     */
    public function test_login_works_for_different_roles($role)
    {
        $user = User::factory()->create([
            'email' => "{$role}@example.com",
            'password' => bcrypt('password'),
            'role' => $role,
        ]);

        $response = $this->postJson('/api/login', [
            'email' => "{$role}@example.com",
            'password' => 'password'
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token', 'user'])
                 ->assertJsonPath('user.role', $role);
    }

    public static function userRolesProvider(): array
    {
        return [
            ['admin'],
            ['editor']
        ];
    }

    public function test_login_fails_for_invalid_credentials()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'fake@example.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertStatus(401);
    }
}

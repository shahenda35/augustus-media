<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostDDTTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @dataProvider rolesCanCreatePostsProvider
     */
    public function test_roles_can_create_posts($role)
    {
        $user = User::factory()->create([
            'role' => $role,
            'password' => bcrypt('password')
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $payload = [
            'title' => ucfirst($role) . ' Post Title',
            'short_description' => 'Post by ' . $role,
            'content' => 'Example content here',
            'status' => 'draft'
        ];

        $response = $this->postJson('/api/posts', $payload, [
            'Authorization' => "Bearer {$token}"
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', ucfirst($role) . ' Post Title');
    }

    public static function rolesCanCreatePostsProvider(): array
    {
        return [
            ['admin'],
            ['editor']
        ];
    }

    /**
     * @dataProvider rolesCannotCreatePostsProvider
     */
    public function test_inactive_users_cannot_create_posts($role)
    {
        $user = User::factory()->create([
            'role' => $role,
            'is_active' => false,
            'password' => bcrypt('password')
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $payload = [
            'title' => 'Inactive User Post',
            'short_description' => 'Inactive',
            'content' => 'Should fail',
            'status' => 'draft'
        ];

        $response = $this->postJson('/api/posts', $payload, [
            'Authorization' => "Bearer {$token}"
        ]);

        $response->assertStatus(403);
    }

    public static function rolesCannotCreatePostsProvider(): array
    {
        return [
            ['admin'],
            ['editor']
        ];
    }
}

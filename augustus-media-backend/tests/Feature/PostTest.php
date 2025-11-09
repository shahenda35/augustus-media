<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_published_post_and_views_increment()
    {
        $user = User::factory()->create();
        $post = Post::factory()->create([
            'status' => 'published',
            'published_at' => now(),
            'views' => 0,
            'user_id' => $user->id
        ]);

        $this->getJson("/api/posts/{$post->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['id' => $post->id]);

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'views' => 1]);
    }

    public function test_editor_can_create_post()
    {
        $editor = User::factory()->create([
            'role' => 'editor',
            'password' => bcrypt('password')
        ]);

        $token = $editor->createToken('test')->plainTextToken;

        $payload = [
            'title' => 'New Post Title',
            'short_description' => 'Short desc',
            'content' => 'Content here',
            'status' => 'draft'
        ];

        $this->postJson('/api/posts', $payload, ['Authorization' => "Bearer {$token}"])
            ->assertStatus(201)
            ->assertJsonFragment(['title' => 'New Post Title']);

        $this->assertDatabaseHas('posts', ['title' => 'New Post Title']);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class TrendingDDTTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @dataProvider trendingProvider
     */
    public function test_trending_posts_are_sorted_correctly($case, $postsData, $expectedTopTitle)
    {
        $user = User::factory()->create(['role' => 'editor']);

        foreach ($postsData as $data) {
            Post::factory()->create(array_merge([
                'user_id' => $user->id,
                'status' => 'published',
            ], $data));
        }

        $response = $this->getJson('/api/trending');
        $response->assertStatus(200);

        $titles = collect($response->json('data'))->pluck('title')->toArray();

        $this->assertEquals(
            $expectedTopTitle,
            $titles[0],
            "[$case] Expected top trending post to be '{$expectedTopTitle}', got '{$titles[0]}'"
        );
    }

    /**
     * Provide different test scenarios for trending logic.
     */
    public static function trendingProvider(): array
    {
        return [
            'High views wins even if older' => [
                'case' => 'High views vs low views',
                'postsData' => [
                    [
                        'title' => 'Old but Popular',
                        'views' => 5000,
                        'published_at' => Carbon::now()->subDays(5),
                    ],
                    [
                        'title' => 'New but Unseen',
                        'views' => 100,
                        'published_at' => Carbon::now()->subDay(),
                    ],
                ],
                'expectedTopTitle' => 'Old but Popular',
            ],
            'Newer post wins with same views' => [
                'case' => 'Equal views, different age',
                'postsData' => [
                    [
                        'title' => 'Older Post',
                        'views' => 1000,
                        'published_at' => Carbon::now()->subDays(10),
                    ],
                    [
                        'title' => 'Newer Post',
                        'views' => 1000,
                        'published_at' => Carbon::now()->subDay(),
                    ],
                ],
                'expectedTopTitle' => 'Newer Post',
            ],
           'Balanced freshness and views' => [
                'case' => 'Freshness boosts recent posts',
                'postsData' => [
                    [
                        'title' => 'Fresh Post',
                        'views' => 1000,
                        'published_at' => Carbon::now()->subDay(),
                    ],
                    [
                        'title' => 'Very Old but Popular',
                        'views' => 1500,
                        'published_at' => Carbon::now()->subDays(30),
                    ],
                ],
                'expectedTopTitle' => 'Very Old but Popular',
            ],

        ];
    }
}

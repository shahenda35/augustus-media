<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class TrendingService
{
    /**
     * Return top N trending posts
     *
     * Score = (views * 0.7) + (freshness * 0.3)
     * freshness = inverse of post age (1 / age_in_days), if age is 0 use 1
     *
     * @param int $limit
     * @return Collection
     */
    public function getTopTrending(int $limit = 5): Collection
    {
        $posts = Post::where('status', 'published')
            ->whereNotNull('published_at')
            ->with('author')
            ->get();

        $scored = $posts->map(function (Post $post) {
            $publishedAt = $post->published_at ?? now();
            $ageInDays = Carbon::now()->diffInDays($publishedAt);
            $freshness = $ageInDays > 0 ? 1 / $ageInDays : 1;
            $score = ($post->views * 0.7) + (($freshness * 1000)* 0.3);
            $post->score = $score;
            return $post;
        });

        return $scored->sortByDesc('score')->take($limit)->values();
    }
}

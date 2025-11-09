<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Resources\PostResource;
use App\Services\TrendingService;

class TrendingController extends Controller
{
    protected $trendingService;

    public function __construct(TrendingService $trendingService)
    {
        $this->trendingService = $trendingService;
    }

    public function index()
    {
        $posts = $this->trendingService->getTopTrending(5);
        return PostResource::collection($posts);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Resources\PostResource;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $perPage = $request->query('per_page', 9);
        $publishedOnly = $request->query('published_only');

        $query = Post::query();

        if (method_exists(Post::class, 'author')) {
            $query->with('author');
        }

        $user = null;
        if ($request->bearerToken()) {
            try {
                $user = \Laravel\Sanctum\PersonalAccessToken::findToken($request->bearerToken())?->tokenable;
            } catch (\Exception $e) {
                \Log::error('Token validation error: ' . $e->getMessage());
            }
        }

        if ($user) {
            if ($publishedOnly === 'true') {
                $query->where('status', 'published')->whereNotNull('published_at');
            } else {
                $query->where(function($q) use ($user) {
                    $q->where('status', 'published')
                      ->whereNotNull('published_at')
                      ->orWhere(function($subQ) use ($user) {
                          $subQ->where('status', 'draft')
                               ->where('user_id', $user->id);
                      });
                });
            }
        } else {
            $query->where('status', 'published')->whereNotNull('published_at');
        }

        if ($q) {
            $query->where('title', 'like', "%{$q}%");
        }

        $posts = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        if ($post->status !== 'published' && !auth()->check()) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $post->increment('views');
        $post->refresh();

        if (method_exists(Post::class, 'author')) {
            $post->load('author');
        }

        return new PostResource($post);
    }

    public function store(StorePostRequest $request)
    {
        if (!auth()->user()->is_active) {
            return response()->json(['message' => 'Account is inactive'], 403);
        }
        
        $data = $request->validated();

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
            
            $originalSlug = $data['slug'];
            $count = 1;
            while (Post::where('slug', $data['slug'])->exists()) {
                $data['slug'] = $originalSlug . '-' . $count;
                $count++;
            }
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        $data['user_id'] = auth()->id();

        $post = Post::create($data);

        return new PostResource($post);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        // Check if user is active
        if (!auth()->user()->is_active) {
            return response()->json(['message' => 'Account is inactive'], 403);
        }
        
        // Check if user can edit this post
        if (!auth()->user()->isAdmin() && $post->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validated();

        // Update slug if title changed and no slug provided
        if ($request->has('title') && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
            
            // Ensure unique slug (excluding current post)
            $originalSlug = $data['slug'];
            $count = 1;
            while (Post::where('slug', $data['slug'])->where('id', '!=', $post->id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $count;
                $count++;
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        // Set published_at if status changed to published
        if ($data['status'] === 'published' && $post->status !== 'published') {
            $data['published_at'] = now();
        } elseif ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        $post->update($data);

        return new PostResource($post);
    }

    public function destroy(Request $request, Post $post)
    {
        // Check if user can delete this post
        if (!auth()->user()->isAdmin() && $post->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Delete associated image
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }
}
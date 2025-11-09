<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Post;

class PostPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && in_array($user->role, ['admin', 'editor']);
    }

    public function update(User $user, Post $post): bool
    {
        return $user->is_active && ($user->isAdmin() || $post->user_id === $user->id);
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->is_active && ($user->isAdmin() || $post->user_id === $user->id);
    }
}

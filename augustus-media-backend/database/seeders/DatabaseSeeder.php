<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@augustus.com',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Editor',
            'email' => 'editor@augustus.com',
            'password' => Hash::make('Editor@123'),
            'role' => 'editor',
            'is_active' => true,
        ]);

        User::factory()->count(2)->create();

        Post::factory()->count(20)->create();
    }
}

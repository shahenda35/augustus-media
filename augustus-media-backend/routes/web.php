<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response()->json([
        'message' => 'Augustus Media API',
        'version' => '1.0.0',
        'api_base_url' => url('/api'),
        'endpoints' => [
            'auth' => [
                'login' => 'POST /api/login',
                'logout' => 'POST /api/logout'
            ],
            'posts' => [
                'list' => 'GET /api/posts',
                'show' => 'GET /api/posts/{id}',
                'create' => 'POST /api/posts',
                'update' => 'PUT /api/posts/{id}',
                'delete' => 'DELETE /api/posts/{id}'
            ],
            'trending' => 'GET /api/trending',
            'users' => [
                'list' => 'GET /api/users (admin only)',
                'create' => 'POST /api/users (admin only)',
                'update' => 'PUT /api/users/{id} (admin only)',
                'delete' => 'DELETE /api/users/{id} (admin only)'
            ]
        ]
    ]);
});

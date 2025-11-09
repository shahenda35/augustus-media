<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected function assertAdmin(Request $request)
    {
        if (! $request->user()->isAdmin()) {
            abort(403, 'Only admins can access this resource.');
        }
    }

    public function index(Request $request)
    {
        $this->assertAdmin($request);

        $users = User::paginate(15);
        return UserResource::collection($users);
    }

    public function store(StoreUserRequest $request)
    {
        $this->assertAdmin($request);

        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->assertAdmin($request);

        $data = $request->validated();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return new UserResource($user);
    }

    public function destroy(Request $request, User $user)
    {
        $this->assertAdmin($request);

        $user->delete();

        return response()->json(['message' => 'Deleted']);
    }
}

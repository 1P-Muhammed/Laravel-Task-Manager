<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(RegisterRequest $request)
    {
        if ($request->role === 'admin') {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'password' => Hash::make($request->password),
            ]);
        }else {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
        }
        return response()->json([
            'Message' => 'User registered successfully.',
            'User' => $user
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->only(['email', 'password']))) {
            return response()->json([
                'error' => 'User data invalid'
            ], 400);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('authToken')->plainTextToken;
        return response()->json([
            'User' => $user,
            'Access Token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'Message' => 'Logout successfully'
        ]);
    }

    public function getUser()
    {   
        $userId = Auth::user()->id;
        $user = User::with('profile')->findOrFail($userId);
        return new UserResource($user);
    }

    public function getallUsers()
    {   

        $user = User::with('profile')->get();
        return UserResource::collection($user);
    }

    public function getUserProfile()
    {
        $userId = Auth::user()->id;
        $profile = User::findOrFail($userId)->profile;
        return response()->json($profile);
    }

    public function getUserTasks()
    {
        $userId = Auth::user()->id;
        $tasks = User::findOrFail($userId)->tasks;
        return response()->json(['Tasks', $tasks]);
    }

}

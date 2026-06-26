<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Pennant\Feature;

class AuthenticatedSessionController extends Controller
{
    public function store(LoginRequest $request)
    {
        $request->authenticate();
        $user = $request->user();
        
        // Handle super admin (Admin model) differently
        if ($user instanceof \App\Models\Admin) {
            return response()->json([
                'success' => true,
                'message' => 'Yay! success to login',
                'data' => array_merge($user->toArray(), [
                    'token' => 'super-admin-token', // Admin doesn't use Sanctum tokens
                    'permissions' => ['*'], // Super admin has all permissions
                    'features' => Feature::all(),
                ]),
            ]);
        }
        
        /** @var \App\Models\Tenants\User $user */
        $token = $user->createToken($user->getRememberTokenName());

        return response()->json([
            'success' => true,
            'message' => 'Yay! success to login',
            'data' => array_merge($user->toArray(), [
                'token' => $token->plainTextToken,
                'permissions' => $user->roles()->first()->permissions()->where('guard_name', 'sanctum')->pluck('name')->toArray(),
                'features' => Feature::all(),
            ]),
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->noContent();
    }
}

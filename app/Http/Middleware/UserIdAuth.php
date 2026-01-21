<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class UserIdAuth
{
    public function handle(Request $request, Closure $next)
    {
        $userId = $request->input('user_id') ?? $request->query('user_id');

        if (!$userId) {
            return response()->json([
                'value' => 0,
                'message' => 'user_id wajib dikirim!',
            ], 200);
        }

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'value' => 0,
                'message' => 'User tidak ditemukan!',
            ], 200);
        }

        $request->setUserResolver(fn() => $user);

        return $next($request);
    }
}

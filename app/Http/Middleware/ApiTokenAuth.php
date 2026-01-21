<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        // ambil token dari header Authorization: Bearer xxx
        $auth = $request->header('Authorization', '');
        $token = '';

        if (preg_match('/Bearer\s+(\S+)/', $auth, $m)) {
            $token = $m[1];
        }

        // fallback: boleh dari body/query (opsional)
        if ($token === '') {
            $token = $request->input('user_token') ?? $request->query('user_token') ?? '';
        }

        if ($token === '') {
            return response()->json([
                'value' => 0,
                'message' => 'User token tidak ada!',
            ], 200);
        }

        $user = User::where('api_token', $token)->first();

        if (!$user) {
            return response()->json([
                'value' => 0,
                'message' => 'User token invalid!',
            ], 200);
        }

        // “login-in” user ke request (supaya gampang dipakai controller)
        $request->setUserResolver(fn() => $user);

        return $next($request);
    }
}

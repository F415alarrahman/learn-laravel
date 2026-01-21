<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiSecurity
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->input('token') ?? $request->query('token') ?? '';

        if ($token === '') {
            return response()->json([
                'value' => 0,
                'message' => 'Token tidak boleh kosong!',
            ], 200);
        }

        $xusername = $request->header('x-username', '');
        $xpassword = $request->header('x-password', '');

        $ok = DB::table('settings')
            ->where('token', $token)
            ->where('xusername', $xusername)
            ->whereRaw('xpassword = MD5(?)', [$xpassword])
            ->exists();

        if (!$ok) {
            return response()->json([
                'value' => 0,
                'message' => "You don't have authorization!",
            ], 200);
        }

        return $next($request);
    }
}

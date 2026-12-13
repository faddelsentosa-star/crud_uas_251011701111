<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenAuth
{
    /**
     * Validasi Bearer Token pada request REST API yang terproteksi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (!$plainToken) {
            return response()->json([
                'success' => false,
                'message' => 'Token autentikasi tidak valid atau belum disertakan.',
                'data' => null,
            ], 401);
        }

        $tokenRecord = ApiToken::query()
            ->with('user')
            ->where('token', hash('sha256', $plainToken))
            ->first();

        if (!$tokenRecord || !$tokenRecord->user || ($tokenRecord->expires_at && $tokenRecord->expires_at->isPast())) {
            return response()->json([
                'success' => false,
                'message' => 'Token autentikasi tidak valid atau telah kedaluwarsa.',
                'data' => null,
            ], 401);
        }

        $tokenRecord->forceFill(['last_used_at' => now()])->save();

        Auth::setUser($tokenRecord->user);
        $request->setUserResolver(fn () => $tokenRecord->user);
        $request->attributes->set('current_api_token', $tokenRecord);

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    /**
     * POST /api/login — Login via Email atau Username + Password, mengembalikan Bearer Token.
     */
    public function login(Request $request): JsonResponse
    {
        $loginValue = trim((string) ($request->input('login') ?? $request->input('email') ?? $request->input('username') ?? ''));
        $password = (string) $request->input('password', '');

        $request->merge(['login' => $loginValue]);

        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::query()->where($field, $loginValue)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email/username atau password tidak sesuai.',
                'data' => null,
            ], 401);
        }

        $issued = ApiToken::issueFor($user, (string) $request->input('device_name', 'api-client'));

        return response()->json([
            'success' => true,
            'message' => 'Login API berhasil.',
            'data' => [
                'token' => $issued['plainTextToken'],
                'token_type' => 'Bearer',
                'expires_at' => $issued['record']->expires_at?->toIso8601String(),
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                ],
            ],
        ], 200);
    }

    /**
     * POST /api/logout — Revoke token API aktif.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('current_api_token');
        if ($token instanceof ApiToken) {
            $token->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout API berhasil. Token aktif telah dicabut.',
            'data' => null,
        ], 200);
    }

    /**
     * GET /api/me — Profil user yang sedang login via Bearer Token.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'Profil pengguna berhasil diambil.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
            ],
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private ActivityLogService $activityLog) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::query()->where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        if (! $user->isActive()) {
            return response()->json([
                'message' => match ($user->status) {
                    AccountStatus::Pending => 'Akun Anda masih menunggu verifikasi Admin.',
                    AccountStatus::Rejected => 'Pendaftaran akun Anda ditolak.',
                    default => 'Akun Anda tidak aktif.',
                },
                'status' => $user->status?->value,
                'rejection_reason' => $user->rejection_reason,
            ], 403);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        $this->activityLog->log($user, 'api.login', $user, "{$user->name} masuk melalui REST API.");

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->currentAccessToken()?->delete();

        $this->activityLog->log($user, 'api.logout', $user, "{$user->name} keluar melalui REST API.");

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'data' => new UserResource($request->user()),
        ]);
    }
}

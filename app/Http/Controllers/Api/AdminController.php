<?php

namespace App\Http\Controllers\Api;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Http\Requests\Admin\VerifyUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AccountService;
use App\Services\StatisticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminController extends Controller
{
    public function __construct(
        private AccountService $accountService,
        private StatisticsService $statistics,
    ) {}

    public function users(Request $request): AnonymousResourceCollection
    {
        $query = User::query();

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return UserResource::collection($query->orderByDesc('created_at')->paginate(15));
    }

    public function verifyUser(VerifyUserRequest $request, User $user): JsonResponse
    {
        $approve = $request->validated('decision') === 'approve';

        $updated = $this->accountService->verifyUser(
            $user,
            $request->user(),
            $approve,
            $request->validated('rejection_reason'),
        );

        return response()->json([
            'message' => $approve ? 'Akun berhasil disetujui.' : 'Akun ditolak.',
            'data' => new UserResource($updated),
        ]);
    }

    public function updateUserStatus(UpdateUserStatusRequest $request, User $user): JsonResponse
    {
        $updated = $this->accountService->updateAccountStatus(
            $user,
            AccountStatus::from($request->validated('status')),
            $request->user(),
            $request->validated('reason'),
        );

        return response()->json([
            'message' => 'Status akun berhasil diperbarui.',
            'data' => new UserResource($updated),
        ]);
    }

    public function statistics(): JsonResponse
    {
        return response()->json([
            'data' => $this->statistics->adminSummary(),
        ]);
    }
}

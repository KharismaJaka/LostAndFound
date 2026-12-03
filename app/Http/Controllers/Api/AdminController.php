<?php

namespace App\Http\Controllers\Api;

use App\Enums\AccountStatus;
use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Http\Requests\Admin\VerifyUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminController extends Controller
{
    public function __construct(private AccountService $accountService) {}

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
            'data' => [
                'total_users' => User::query()->role(UserRole::User)->count(),
                'total_satpam' => User::query()->role(UserRole::Satpam)->count(),
                'pending_users' => User::query()->role(UserRole::User)->where('status', AccountStatus::Pending->value)->count(),
                'total_items' => Item::query()->count(),
                'lost_items' => Item::query()->where('type', ItemType::Lost->value)->count(),
                'found_items' => Item::query()->where('type', ItemType::Found->value)->count(),
                'active_claims' => Claim::query()->whereIn('status', [ClaimStatus::Pending->value, ClaimStatus::Approved->value])->count(),
                'returned_items' => Item::query()
                    ->whereIn('lifecycle_status', [ItemLifecycleStatus::Returned->value, ItemLifecycleStatus::Resolved->value])
                    ->count(),
            ],
        ]);
    }
}

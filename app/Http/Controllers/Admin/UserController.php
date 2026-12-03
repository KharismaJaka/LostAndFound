<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSatpamRequest;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Http\Requests\Admin\VerifyUserRequest;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private AccountService $accountService) {}

    public function verifications(Request $request): View
    {
        $status = $request->query('status', AccountStatus::Pending->value);

        $query = User::query()
            ->role(UserRole::User)
            ->with('verifier');

        if (AccountStatus::tryFrom($status)) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.verifications', compact('users', 'status'));
    }

    public function verify(VerifyUserRequest $request, User $user): RedirectResponse
    {
        $approve = $request->validated('decision') === 'approve';

        $this->accountService->verifyUser(
            $user,
            $request->user(),
            $approve,
            $request->validated('rejection_reason'),
        );

        $msg = $approve
            ? "Akun {$user->name} telah disetujui dan diaktifkan."
            : "Pendaftaran {$user->name} ditolak.";

        return back()->with('success', $msg);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $query = User::query()->whereIn('role', [UserRole::User->value, UserRole::Admin->value]);

        if ($search !== '') {
            $needle = '%'.mb_strtolower($search).'%';
            $query->where(function ($q) use ($needle): void {
                $q->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(COALESCE(student_number, \'\')) LIKE ?', [$needle]);
            });
        }

        if ($status && AccountStatus::tryFrom($status)) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'status'));
    }

    public function satpamIndex(): View
    {
        $satpams = User::query()
            ->role(UserRole::Satpam)
            ->withCount(['verifiedItems', 'receivedItems', 'reviewedClaims', 'handoversAsOfficer'])
            ->latest()
            ->paginate(15);

        return view('admin.satpam.index', compact('satpams'));
    }

    public function storeSatpam(StoreSatpamRequest $request): RedirectResponse
    {
        $satpam = $this->accountService->createSatpam($request->validated(), $request->user());

        return redirect()->route('admin.satpam.index')
            ->with('success', "Akun Satpam {$satpam->name} berhasil dibuat.");
    }

    public function updateStatus(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        $newStatus = AccountStatus::from($request->validated('status'));

        $this->accountService->updateAccountStatus(
            $user,
            $newStatus,
            $request->user(),
            $request->validated('reason'),
        );

        return back()->with('success', "Status akun {$user->name} diperbarui menjadi {$newStatus->label()}.");
    }
}

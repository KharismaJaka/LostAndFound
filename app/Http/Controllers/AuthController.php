<?php

namespace App\Http\Controllers;

use App\Enums\AccountStatus;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AccountService;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private AccountService $accountService,
        private ActivityLogService $activityLog,
    ) {}

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = $this->accountService->registerUser($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account.status')
            ->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi Admin.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->status === AccountStatus::Inactive) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan oleh Administrator.',
            ])->onlyInput('email');
        }

        if (! $user->isActive()) {
            return redirect()->route('account.status');
        }

        $this->activityLog->log($user, 'auth.login', $user, "{$user->name} berhasil masuk ke aplikasi web.");

        $fallback = match (true) {
            $user->isAdmin() => route('admin.dashboard'),
            $user->isSatpam() => route('satpam.dashboard'),
            default => route('user.dashboard'),
        };

        return redirect()->intended($fallback);
    }

    public function accountStatus(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isActive()) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : ($user->isSatpam() ? 'satpam.dashboard' : 'user.dashboard'));
        }

        return view('auth.account-status', compact('user'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            $this->activityLog->log($user, 'auth.logout', $user, "{$user->name} keluar dari aplikasi web.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}

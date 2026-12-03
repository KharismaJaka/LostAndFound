<?php

namespace App\Http\Middleware;

use App\Enums\AccountStatus;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Autentikasi diperlukan.'], 401);
            }

            return redirect()->route('login');
        }

        if ($user->isActive()) {
            return $next($request);
        }

        if ($request->is('api/*') || $request->expectsJson()) {
            $user->tokens()->delete();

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

        if ($user->status === AccountStatus::Inactive) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan oleh Administrator.']);
        }

        return redirect()->route('account.status');
    }
}

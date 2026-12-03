<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Services\ActivityLogService;
use App\Services\FileStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private FileStorageService $fileStorage,
        private ActivityLogService $activityLog,
    ) {}

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->only(['name', 'phone', 'student_number']);

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $this->fileStorage->storeProfilePhoto($user, $request->file('profile_photo'));
        }

        $user->update($data);

        $this->activityLog->log($user, 'profile.updated', $user, "{$user->name} memperbarui informasi profil.");

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        $this->activityLog->log($user, 'profile.password_changed', $user, "{$user->name} memperbarui kata sandi.");

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}

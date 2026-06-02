<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private ImageUploadService $imageUpload) {}

    public function edit(): View
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->only(['name', 'email']);

        if ($request->hasFile('profile_photo')) {
            $this->imageUpload->delete($user->profile_photo);
            $data['profile_photo'] = $this->imageUpload->store($request->file('profile_photo'), 'profiles');
        }

        $user->update($data);

        return back()->with('toast', ['type' => 'success', 'message' => 'Profile updated successfully.']);
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->validateCurrentPassword();

        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return back()->with('toast', ['type' => 'success', 'message' => 'Password changed successfully.']);
    }
}

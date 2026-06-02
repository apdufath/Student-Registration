<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private ImageUploadService $imageUpload) {}

    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'password', 'role']);

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $this->imageUpload->store($request->file('profile_photo'), 'profiles');
        }

        User::create($data);

        return redirect()->route('users.index')
            ->with('toast', ['type' => 'success', 'message' => 'User created successfully.']);
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'email', 'role']);

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        if ($request->hasFile('profile_photo')) {
            $this->imageUpload->delete($user->profile_photo);
            $data['profile_photo'] = $this->imageUpload->store($request->file('profile_photo'), 'profiles');
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('toast', ['type' => 'success', 'message' => 'User updated successfully.']);
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $this->imageUpload->delete($user->profile_photo);
        $user->delete();

        return redirect()->route('users.index')
            ->with('toast', ['type' => 'success', 'message' => 'User deleted successfully.']);
    }
}

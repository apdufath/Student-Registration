<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\UpdateThemeRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('settings.index', ['user' => auth()->user()]);
    }

    public function updateTheme(UpdateThemeRequest $request): RedirectResponse|JsonResponse
    {
        $request->user()->update(['theme' => $request->validated('theme')]);

        if ($request->expectsJson()) {
            return response()->json(['theme' => $request->validated('theme')]);
        }

        return back()->with('toast', ['type' => 'success', 'message' => 'Theme preference saved.']);
    }
}

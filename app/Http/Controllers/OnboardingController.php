<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(): View
    {
        return view('onboarding');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department'   => ['nullable', 'string', 'max:100'],
            'job_title'    => ['nullable', 'string', 'max:255'],
            'avatar_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $request->user()->update(array_filter($data, fn ($v) => !is_null($v)));

        return redirect()->route('projects.index');
    }
}

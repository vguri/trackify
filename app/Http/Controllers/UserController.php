<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['projects', 'assignedIssues'])
            ->orderBy('department')
            ->orderBy('name')
            ->get();

        $byDepartment = $users->groupBy('department');

        return view('users.index', compact('byDepartment'));
    }

    public function show(User $user)
    {
        $user->loadCount(['projects', 'assignedIssues']);
        $recentIssues = $user->assignedIssues()
            ->with(['project', 'tags'])
            ->latest()
            ->limit(10)
            ->get();

        return view('users.show', compact('user', 'recentIssues'));
    }
}

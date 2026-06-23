<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Http\Request;

class IssueUserController extends Controller
{
    public function update(Request $request, Project $project, Issue $issue)
    {
        $this->authorize('update', $project);

        $request->validate([
            'user_ids'   => ['array'],
            'user_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $issue->assignees()->sync($request->input('user_ids', []));

        $assignees = $issue->assignees()->orderBy('name')->get(['id', 'name', 'email']);

        return response()->json(['assignees' => $assignees]);
    }
}

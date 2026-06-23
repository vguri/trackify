<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Http\Request;

class IssueTagController extends Controller
{
    public function update(Request $request, Project $project, Issue $issue)
    {
        $this->authorize('update', $project);

        $request->validate([
            'tag_ids'   => ['array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);

        $issue->tags()->sync($request->input('tag_ids', []));

        $tags = $issue->tags()->orderBy('name')->get();

        return response()->json(['tags' => $tags]);
    }
}

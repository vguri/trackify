<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Http\Request;

class IssueTagController extends Controller
{
    public function update(Request $request, Project $project, Issue $issue)
    {
        $request->validate([
            'tag_ids'   => ['array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);

        $issue->tags()->sync($request->input('tag_ids', []));

        $tags = $issue->tags()->orderBy('name')->get();

        return response()->json(['tags' => $tags]);
    }
}

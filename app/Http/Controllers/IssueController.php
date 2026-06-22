<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;

class IssueController extends Controller
{
    public function index()
    {
        $issues = Issue::with(['project', 'tags', 'assignees'])
            ->latest()
            ->paginate(15);

        return view('issues.index', compact('issues'));
    }

    public function create(Project $project)
    {
        return view('issues.create', compact('project'));
    }

    public function store(StoreIssueRequest $request, Project $project)
    {
        $issue = $project->issues()->create($request->validated());

        return redirect()->route('projects.issues.show', [$project, $issue])
            ->with('success', 'Issue created successfully.');
    }

    public function show(Project $project, Issue $issue)
    {
        $issue->load(['tags', 'assignees', 'project']);
        $allTags   = Tag::orderBy('name')->get();
        $allUsers  = User::orderBy('name')->get();

        return view('issues.show', compact('project', 'issue', 'allTags', 'allUsers'));
    }

    public function edit(Project $project, Issue $issue)
    {
        return view('issues.edit', compact('project', 'issue'));
    }

    public function update(UpdateIssueRequest $request, Project $project, Issue $issue)
    {
        $issue->update($request->validated());

        return redirect()->route('projects.issues.show', [$project, $issue])
            ->with('success', 'Issue updated successfully.');
    }

    public function destroy(Project $project, Issue $issue)
    {
        $issue->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Issue deleted.');
    }
}

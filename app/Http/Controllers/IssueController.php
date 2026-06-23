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
    public function create(Project $project)
    {
        $allTags  = Tag::orderBy('name')->get();
        $allUsers = User::orderBy('name')->get();
        return view('issues.create', compact('project', 'allTags', 'allUsers'));
    }

    public function store(StoreIssueRequest $request, Project $project)
    {
        $issue = $project->issues()->create($request->safe()->except(['tag_ids', 'assignee_ids']));

        if ($request->filled('tag_ids')) {
            $issue->tags()->sync($request->tag_ids);
        }

        if ($request->filled('assignee_ids')) {
            $issue->assignees()->sync($request->assignee_ids);
        }

        return redirect()->route('projects.issues.show', [$project, $issue])
            ->with('success', 'Issue created.');
    }

    public function show(Project $project, Issue $issue)
    {
        $issue->load(['tags', 'assignees', 'project']);
        $allTags  = Tag::orderBy('name')->get();
        $allUsers = User::orderBy('name')->get();

        return view('issues.show', compact('project', 'issue', 'allTags', 'allUsers'));
    }

    public function edit(Project $project, Issue $issue)
    {
        $this->authorize('update', $project);

        $allTags  = Tag::orderBy('name')->get();
        $allUsers = User::orderBy('name')->get();
        return view('issues.edit', compact('project', 'issue', 'allTags', 'allUsers'));
    }

    public function update(UpdateIssueRequest $request, Project $project, Issue $issue)
    {
        $this->authorize('update', $project);

        $issue->update($request->safe()->except(['tag_ids', 'assignee_ids']));

        if ($request->has('tag_ids')) {
            $issue->tags()->sync($request->tag_ids ?? []);
        }

        if ($request->has('assignee_ids')) {
            $issue->assignees()->sync($request->assignee_ids ?? []);
        }

        return redirect()->route('projects.issues.show', [$project, $issue])
            ->with('success', 'Issue updated.');
    }

    public function destroy(Project $project, Issue $issue)
    {
        $this->authorize('delete', $project);

        $issue->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Issue deleted.');
    }
}

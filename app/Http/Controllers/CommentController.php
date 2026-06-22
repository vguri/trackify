<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Issue;
use App\Models\Project;

class CommentController extends Controller
{
    public function index(Project $project, Issue $issue)
    {
        $comments = $issue->comments()->paginate(5);

        return response()->json([
            'comments'    => $comments->items(),
            'next_page'   => $comments->nextPageUrl(),
            'total'       => $comments->total(),
        ]);
    }

    public function store(StoreCommentRequest $request, Project $project, Issue $issue)
    {
        $comment = $issue->comments()->create($request->validated());

        return response()->json([
            'comment' => $comment,
        ], 201);
    }
}

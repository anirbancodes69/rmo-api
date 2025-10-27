<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $this->authorize('view', $task);
        
        $request->validate([
            'body' => 'required|string',
        ]);

        $comment = Comment::create([
            'task_id' => $task->id,
            'user_id' => $request->user()->id,
            'body' => $request->body,
        ]);

        // Log activity
        Activity::create([
            'user_id' => $request->user()->id,
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'description' => 'commented on task',
        ]);

        $comment->load('user');

        return response()->json($comment, Response::HTTP_CREATED);
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);
        
        $request->validate([
            'body' => 'required|string',
        ]);

        $comment->update([
            'body' => $request->body,
        ]);

        $comment->load('user');

        return response()->json($comment);
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        
        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully']);
    }
}

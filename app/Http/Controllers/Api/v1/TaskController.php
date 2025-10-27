<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $projectId = $request->query('project_id');
        
        $query = Task::with(['project', 'creator', 'assignee', 'comments']);
        
        if ($projectId) {
            // Ensure user has access to this project's workspace
            $project = Project::with('workspace')->find($projectId);
            if (!$project || !$user->workspaces()->where('workspaces.id', $project->workspace_id)->exists()) {
                return response()->json(['error' => 'Project not found'], 404);
            }
            $query->where('project_id', $projectId);
        } else {
            // Only show tasks from user's workspaces
            $workspaceIds = $user->workspaces()->pluck('workspaces.id');
            $query->whereHas('project', function ($q) use ($workspaceIds) {
                $q->whereIn('workspace_id', $workspaceIds);
            });
        }
        
        $tasks = $query->get();
        
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date|after_or_equal:today',
            'priority' => 'nullable|in:1,2,3',
            'status' => 'nullable|in:todo,in_progress,done',
        ]);

        // Ensure user has access to the project's workspace
        $user = $request->user();
        $project = Project::with('workspace')->find($request->project_id);
        if (!$project || !$user->workspaces()->where('workspaces.id', $project->workspace_id)->exists()) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        $data = $request->all();
        $data['creator_id'] = $user->id;

        $task = Task::create($data);

        // Log activity
        Activity::create([
            'user_id' => $user->id,
            'subject_type' => Task::class,
            'subject_id' => $task->id,
            'description' => 'created task',
        ]);

        $task->load(['project', 'creator', 'assignee']);

        return response()->json($task, Response::HTTP_CREATED);
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        
        $task->load(['project.workspace', 'creator', 'assignee', 'comments.user']);
        
        return response()->json($task);
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'nullable|in:1,2,3',
            'status' => 'nullable|in:todo,in_progress,done',
        ]);

        $oldAssignee = $task->assignee_id;
        $task->update($request->all());

        // Log activity for status changes
        if ($request->has('status')) {
            Activity::create([
                'user_id' => $request->user()->id,
                'subject_type' => Task::class,
                'subject_id' => $task->id,
                'description' => 'updated task status to ' . $task->status,
            ]);
        }

        // Log activity for assignee changes
        if ($request->has('assignee_id') && $oldAssignee !== $task->assignee_id) {
            Activity::create([
                'user_id' => $request->user()->id,
                'subject_type' => Task::class,
                'subject_id' => $task->id,
                'description' => 'assigned task',
            ]);
        }

        $task->load(['project', 'creator', 'assignee']);

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}

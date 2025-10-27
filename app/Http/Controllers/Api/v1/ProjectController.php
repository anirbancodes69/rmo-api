<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $workspaceId = $request->query('workspace_id');
        
        $query = Project::with(['workspace', 'tasks']);
        
        if ($workspaceId) {
            // Ensure user has access to this workspace
            $workspace = $user->workspaces()->find($workspaceId);
            if (!$workspace) {
                return response()->json(['error' => 'Workspace not found'], 404);
            }
            $query->where('workspace_id', $workspaceId);
        } else {
            // Only show projects from user's workspaces
            $workspaceIds = $user->workspaces()->pluck('workspaces.id');
            $query->whereIn('workspace_id', $workspaceIds);
        }
        
        $projects = $query->get();
        
        return response()->json($projects);
    }

    public function store(Request $request)
    {
        $request->validate([
            'workspace_id' => 'required|exists:workspaces,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        // Ensure user has access to the workspace
        $user = $request->user();
        $workspace = $user->workspaces()->find($request->workspace_id);
        if (!$workspace) {
            return response()->json(['error' => 'Workspace not found'], 404);
        }

        $project = Project::create($request->all());

        return response()->json($project, Response::HTTP_CREATED);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);
        
        $project->load(['workspace', 'tasks.assignee', 'tasks.creator']);
        
        return response()->json($project);
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'progress' => 'nullable|integer|min:0|max:100',
        ]);

        $project->update($request->all());

        return response()->json($project);
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        
        $project->delete();

        return response()->json(['message' => 'Project deleted successfully']);
    }
}

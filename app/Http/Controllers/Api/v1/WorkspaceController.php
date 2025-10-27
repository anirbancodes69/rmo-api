<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $workspaces = $user->workspaces()->with(['projects', 'users'])->get();
        
        return response()->json($workspaces);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $workspace = Workspace::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        // Add current user as admin
        $workspace->users()->attach($request->user()->id, ['role' => 'admin']);

        return response()->json($workspace, Response::HTTP_CREATED);
    }

    public function show(Workspace $workspace)
    {
        $this->authorize('view', $workspace);
        
        $workspace->load(['projects', 'users']);
        
        return response()->json($workspace);
    }

    public function update(Request $request, Workspace $workspace)
    {
        $this->authorize('update', $workspace);
        
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $workspace->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json($workspace);
    }

    public function destroy(Workspace $workspace)
    {
        $this->authorize('delete', $workspace);
        
        $workspace->delete();

        return response()->json(['message' => 'Workspace deleted successfully']);
    }
}

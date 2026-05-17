<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Client;
use App\Models\Activity;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('client');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $projects = $query->latest()->paginate(12)->withQueryString();
        $clients  = Client::where('status', 'active')->orderBy('name')->get();

        return view('admin.projects.index', compact('projects', 'clients'));
    }

    public function create()
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        return view('admin.projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:200',
            'client_id'      => 'required|exists:clients,id',
            'description'    => 'nullable|string',
            'scope_of_work'  => 'nullable|string',
            'value'          => 'required|numeric|min:0',
            'dp_amount'      => 'nullable|numeric|min:0',
            'status'         => 'required|in:pending,in_progress,revision,completed,cancelled',
            'start_date'     => 'nullable|date',
            'deadline'       => 'nullable|date|after_or_equal:start_date',
            'completed_date' => 'nullable|date',
            'progress'       => 'required|integer|min:0|max:100',
            'notes'          => 'nullable|string',
        ]);

        $validated['project_code'] = Project::generateCode();
        $validated['created_by']   = auth()->id();

        $project = Project::create($validated);
        Activity::log('project_created', "Projek baru: {$project->name}", $project->project_code, $project);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', "Projek {$project->name} berhasil ditambahkan!");
    }

    public function show(Project $project)
    {
        $project->load(['client', 'invoices', 'spk']);
        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $clients = Client::where('status', 'active')->orderBy('name')->get();
        return view('admin.projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:200',
            'client_id'      => 'required|exists:clients,id',
            'description'    => 'nullable|string',
            'scope_of_work'  => 'nullable|string',
            'value'          => 'required|numeric|min:0',
            'dp_amount'      => 'nullable|numeric|min:0',
            'status'         => 'required|in:pending,in_progress,revision,completed,cancelled',
            'start_date'     => 'nullable|date',
            'deadline'       => 'nullable|date',
            'completed_date' => 'nullable|date',
            'progress'       => 'required|integer|min:0|max:100',
            'notes'          => 'nullable|string',
        ]);

        $project->update($validated);
        Activity::log('project_updated', "Projek diperbarui: {$project->name}", '', $project);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', "Projek {$project->name} berhasil diperbarui!");
    }

    public function destroy(Project $project)
    {
        $name = $project->name;
        $project->delete();
        Activity::log('project_deleted', "Projek dihapus: {$name}");

        return redirect()->route('admin.projects.index')
            ->with('success', "Projek {$name} berhasil dihapus.");
    }
}

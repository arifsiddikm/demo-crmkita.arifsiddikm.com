<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Note::where('created_by', auth()->id());

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('content', 'like', "%{$s}%");
            });
        }

        $notes = $query->orderByDesc('is_pinned')->latest()->paginate(16)->withQueryString();
        $clients  = Client::orderBy('name')->get();
        $projects = Project::orderBy('name')->get();

        return view('admin.notes.index', compact('notes', 'clients', 'projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:200',
            'content'    => 'required|string',
            'color'      => 'nullable|string|max:10',
            'client_id'  => 'nullable|exists:clients,id',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        Note::create([...$request->only(['title', 'content', 'color', 'client_id', 'project_id']), 'created_by' => auth()->id()]);

        return back()->with('success', 'Catatan berhasil disimpan!');
    }

    public function update(Request $request, Note $note)
    {
        // Only owner or superadmin can edit
        if ($note->created_by !== auth()->id() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Tidak bisa mengedit catatan milik orang lain.');
        }
        $request->validate([
            'title'   => 'required|string|max:200',
            'content' => 'required|string',
        ]);

        $note->update($request->only(['title', 'content', 'color', 'client_id', 'project_id']));
        return back()->with('success', 'Catatan berhasil diperbarui!');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return back()->with('success', 'Catatan berhasil dihapus.');
    }

    public function togglePin(Note $note)
    {
        $note->update(['is_pinned' => !$note->is_pinned]);
        return back()->with('success', $note->is_pinned ? 'Catatan disematkan.' : 'Catatan dilepas sematan.');
    }
}

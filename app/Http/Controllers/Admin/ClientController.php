<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::withCount('projects', 'invoices');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $clients = $query->latest()->paginate(12)->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'nullable|email|max:100',
            'phone'            => 'nullable|string|max:20',
            'nik'              => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'city'             => 'nullable|string|max:100',
            'company_name'     => 'nullable|string|max:150',
            'company_position' => 'nullable|string|max:100',
            'npwp'             => 'nullable|string|max:30',
            'notes'            => 'nullable|string',
            'status'           => 'required|in:active,inactive,prospect',
            'avatar'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['created_by'] = auth()->id();

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('clients/avatars', 'public');
        }

        $client = Client::create($validated);

        Activity::log('client_added', "Klien baru ditambahkan: {$client->name}", '', $client);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', "Klien {$client->name} berhasil ditambahkan!");
    }

    public function show(Client $client)
    {
        $client->load(['projects', 'invoices', 'spk']);
        return view('admin.clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'nullable|email|max:100',
            'phone'            => 'nullable|string|max:20',
            'nik'              => 'nullable|string|max:20',
            'address'          => 'nullable|string',
            'city'             => 'nullable|string|max:100',
            'company_name'     => 'nullable|string|max:150',
            'company_position' => 'nullable|string|max:100',
            'npwp'             => 'nullable|string|max:30',
            'notes'            => 'nullable|string',
            'status'           => 'required|in:active,inactive,prospect',
            'avatar'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($client->avatar) Storage::disk('public')->delete($client->avatar);
            $validated['avatar'] = $request->file('avatar')->store('clients/avatars', 'public');
        }

        $client->update($validated);
        Activity::log('client_updated', "Data klien diperbarui: {$client->name}", '', $client);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', "Data klien {$client->name} berhasil diperbarui!");
    }

    public function destroy(Client $client)
    {
        $name = $client->name;
        $client->delete();
        Activity::log('client_deleted', "Klien dihapus: {$name}");

        return redirect()->route('admin.clients.index')
            ->with('success', "Klien {$name} berhasil dihapus.");
    }
}

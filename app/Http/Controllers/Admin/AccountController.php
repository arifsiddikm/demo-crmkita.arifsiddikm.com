<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = User::latest()->paginate(15);
        return view('admin.settings.accounts', compact('accounts'));
    }

    public function create()
    {
        return view('admin.settings.accounts-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',
            'role'     => 'required|in:admin,superadmin',
            'phone'    => 'nullable|string|max:20',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'phone'     => $request->phone,
            'is_active' => true,
        ]);

        return redirect()->route('admin.accounts.index')
            ->with('success', 'Akun berhasil dibuat!');
    }

    public function edit(User $account)
    {
        return view('admin.settings.accounts-edit', ['account' => $account]);
    }

    public function update(Request $request, User $account)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $account->id,
            'role'      => 'required|in:admin,superadmin',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'required|boolean',
            'password'  => 'nullable|confirmed|min:8',
        ]);

        $data = $request->only(['name', 'email', 'role', 'phone', 'is_active']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $account->update($data);
        return redirect()->route('admin.accounts.index')
            ->with('success', 'Akun berhasil diperbarui!');
    }

    public function destroy(User $account)
    {
        if ($account->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $account->delete();
        return back()->with('success', 'Akun berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['items' => User::whereIn('role', ['admin', 'superadmin'])->orderBy('role', 'desc')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.users.form', ['item' => new User(['role' => 'admin'])]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100', 'email' => 'required|email|unique:users,email',
            'role' => ['required', Rule::in(['admin', 'superadmin'])], 'password' => 'required|string|min:8',
        ]);
        User::create($d);
        return redirect()->route('admin.users.index')->with('ok', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['item' => $user]);
    }

    public function update(Request $r, User $user)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100', 'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'superadmin'])], 'password' => 'nullable|string|min:8',
        ]);
        if ($user->id === $r->user()->id) $d['role'] = $user->role; // cannot demote yourself
        if (empty($d['password'])) unset($d['password']);
        $user->update($d);
        return redirect()->route('admin.users.index')->with('ok', 'User saved.');
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->id === $r->user()->id) return back()->withErrors(['user' => 'You cannot delete your own account.']);
        if ($user->isSuperAdmin() && User::where('role', 'superadmin')->count() < 2) {
            return back()->withErrors(['user' => 'At least one super admin must remain.']);
        }
        $user->delete();
        return back()->with('ok', 'User deleted.');
    }
}

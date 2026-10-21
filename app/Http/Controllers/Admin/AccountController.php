<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function edit(Request $r)
    {
        return view('admin.account', ['user' => $r->user()]);
    }

    public function update(Request $r)
    {
        $u = $r->user();
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($u->id)],
            'current_password' => 'required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        if (!empty($d['password']) && !Hash::check($d['current_password'], $u->password)) {
            return back()->withErrors(['current_password' => 'Current password is wrong.']);
        }
        $u->name = $d['name'];
        $u->email = $d['email'];
        if (!empty($d['password'])) $u->password = $d['password'];
        $u->save();
        return back()->with('ok', 'Account updated.');
    }
}

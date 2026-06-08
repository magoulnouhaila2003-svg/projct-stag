<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



use App\Models\User;

class UserController extends Controller
{
    // 📄 LIST USERS
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // ✏ EDIT USER PAGE
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // 🔄 UPDATE USER
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect('/admin/users')->with('success', 'User updated');
    }

    // 🗑 DELETE USER
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return back()->with('success', 'User deleted');
    }
}

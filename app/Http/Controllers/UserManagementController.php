<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);

        return view('superadmin.users.index', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate(['role' => 'required']);

        User::findOrFail($id)->update([
            'role' => $request->role
        ]);

        return back()->with('success', 'Role berhasil diubah.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}

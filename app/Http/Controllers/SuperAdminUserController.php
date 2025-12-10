<?php

namespace App\Http\Controllers;

use App\Models\User;

class SuperAdminUserController extends Controller
{
    public function bannedList()
    {
        $bannedUsers = User::whereNotNull('is_banned_until')
            ->where('is_banned_until', '>', now())
            ->paginate(10);

        return view('superadmin.users.banned', compact('bannedUsers'));
    }

    public function unban($id)
    {
        $user = User::findOrFail($id);

        $user->update(['is_banned_until' => null]);

        return back()->with('success', 'User telah di-unban dan dapat login kembali.');
    }

    public function bannedUsers()
    {
        $bannedUsers = User::whereNotNull('banned_until')->get();

        return view('superadmin.users.banned', compact('bannedUsers'));
    }

    public function unbanUser($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'banned_until' => null,
            'login_attempts' => 0,
        ]);

        return back()->with('success', 'User berhasil di-unban.');
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;

class SuperAdminController extends Controller
{
    public function index()
    {
        // Hitung total user
        $totalUsers = User::count();

        // Hitung post pending
        $pendingPosts = Post::where('status', 'pending')->count();

        // Hitung post approved
        $publishedPosts = Post::where('status', 'approved')->count();

        return view('superadmin.index', compact(
            'totalUsers',
            'pendingPosts',
            'publishedPosts'
        ));
    }

    /**
     * ==========================================================
     *  TAMPILKAN USER YANG MASIH TERBANNED
     * ==========================================================
     */
    public function bannedUsers()
    {
        $bannedUsers = User::whereNotNull('banned_until')
            ->where('banned_until', '>', now())
            ->get();

        return view('superadmin.users.banned', compact('bannedUsers'));
    }

    /**
     * ==========================================================
     *  UNBAN USER
     * ==========================================================
     */
    public function unbanUser($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'banned_until' => null
        ]);

        return back()->with('success', 'User berhasil di-unban.');
    }
}

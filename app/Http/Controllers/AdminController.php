<?php

namespace App\Http\Controllers;

use App\Models\Post;

class AdminController extends Controller
{
    public function index()
    {
        // Statistik postingan
        $pendingPosts  = Post::where('status', 'pending')->count();
        $approvedPosts = Post::where('status', 'approved')->count();
        $rejectedPosts = Post::where('status', 'rejected')->count();

        return view('admin.index', compact(
            'pendingPosts',
            'approvedPosts',
            'rejectedPosts'
        ));
    }
}

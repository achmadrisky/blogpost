<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class SuperAdminPostController extends Controller
{
    public function index()
    {
        $posts = Post::paginate(10);
        return view('superadmin.posts.index', compact('posts'));
    }

    public function approve($id)
    {
        Post::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Post disetujui oleh Super Admin.');
    }

    public function reject($id)
    {
        Post::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('error', 'Post ditolak oleh Super Admin.');
    }
}

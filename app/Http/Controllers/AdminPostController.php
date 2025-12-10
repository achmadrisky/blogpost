<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class AdminPostController extends Controller
{
    public function index()
    {
        // Tambahkan paginate(10) atau sesuai kebutuhan
        $posts = Post::where('status', 'pending')
                     ->latest()
                     ->paginate(10); 

        return view('admin.posts.index', compact('posts'));
    }

    public function approve($id)
    {
        Post::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Post disetujui.');
    }

    public function reject($id)
    {
        Post::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('error', 'Post ditolak.');
    }
}


<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class UserPostController extends Controller
{
    public function index()
    {
        // Tambahkan paginate(10)
        $posts = auth()->user()
            ->posts()
            ->latest()
            ->paginate(10); // ← paginasi di sini

        return view('user.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('user.posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|min:3',
            'content' => 'required'
        ]);

        Post::create([
            'user_id' => auth()->id(),
            'title'   => $request->title,
            'content' => $request->content,
            'status'  => 'pending'
        ]);

        return back()->with('success', 'Post berhasil dibuat dan menunggu validasi Admin.');
    }
}



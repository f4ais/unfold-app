<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'mood' => 'required',
        ]);

        Post::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
            'mood' => $request->mood,
            'is_anonymous' => $request->has('is_anonymous'),
        ]);

        return redirect()->route('posts.index');
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'mood' => 'required',
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'mood' => $request->mood,
            'is_anonymous' => $request->has('is_anonymous'),
        ]);

        return redirect()->route('posts.index');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index');
    }

    public function support(Post $post)
    {
        $post->increment('support_count');

        return redirect()->route('posts.index');
    }

    public function myProfile()
    {
        $user = Auth::user();

        $posts = Post::where('user_id', $user->id)
            ->latest()
            ->get();

        $totalPosts = $posts->count();
        $totalSupport = $posts->sum('support_count');

        return view('posts.my-profile', compact('user', 'posts', 'totalPosts', 'totalSupport'));
    }
}
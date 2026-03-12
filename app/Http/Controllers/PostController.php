<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->paginate(10);

        return view('posts.index', [
            'posts' => $posts,
        ]);
    }

   public function show($id)
{
    $post  = Post::with('user', 'comments.user')->findOrFail($id);
    $users = User::all();

    return view('posts.show', [
        'post'  => $post,
        'users' => $users,
    ]);
}

    public function create()
    {
        $users = User::all();

        return view('posts.create', [
            'users' => $users,
        ]);
    }

    public function store(Request $request)
    {
        Post::create([
            'title'       => $request->title,
            'description' => $request->description,
            'user_id'     => $request->user_id,
        ]);

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully!');
    }

    public function edit($id)
    {
        $post  = Post::findOrFail($id);
        $users = User::all();

        return view('posts.edit', [
            'post'  => $post,
            'users' => $users,
        ]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $post->update([
            'title'       => $request->title,
            'description' => $request->description,
            'user_id'     => $request->user_id,
        ]);

        return redirect()->route('posts.show', $id)
            ->with('success', 'Post updated successfully!');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }
}
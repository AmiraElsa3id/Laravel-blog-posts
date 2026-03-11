<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = session('posts', $this->getDefaultPosts());
    
        return view('posts.index', [
            'posts' => $posts,
        ]);
    }

    public function show(int $id)
    {
        $posts = session('posts', $this->getDefaultPosts());
        $post = null;

        foreach ($posts as $item) {
            if ($item['id'] == $id) {
                $post = $item;
                break;
            }
        }

        if ($post === null) {
            abort(404, 'Post not found.');
        }

        return view('posts.show', [
            'post' => $post,
        ]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $posts = session('posts', $this->getDefaultPosts());

        $newPost = [
            'id'          => count($posts) + 1,
            'title'       => $request->title,
            'description' => $request->description,
            'created_at'  => now()->format('Y-m-d H:i:s'),
            'creator'     => [
                'name'       => $request->creator_name,
                'email'      => $request->creator_email,
                'created_at' => now()->format('Y-m-d H:i:s'),
            ],
        ];

        $posts[] = $newPost;

        session(['posts' => $posts]);

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully!');
    }

    public function edit(int $id)
    {
        $posts = session('posts', $this->getDefaultPosts());
        $post = null;

        foreach ($posts as $item) {
            if ($item['id'] == $id) {
                $post = $item;
                break;
            }
        }

        if ($post === null) {
            abort(404, 'Post not found.');
        }

        return view('posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $posts = session('posts', $this->getDefaultPosts());
        $postIndex = null;

        foreach ($posts as $index => $item) {
            if ($item['id'] == $id) {
                $postIndex = $index;
                break;
            }
        }

        if ($postIndex === null) {
            abort(404, 'Post not found.');
        }

        $posts[$postIndex]['title'] = $request->title;
        $posts[$postIndex]['description'] = $request->description;
        $posts[$postIndex]['creator']['name'] = $request->creator_name;
        $posts[$postIndex]['creator']['email'] = $request->creator_email;

        session(['posts' => $posts]);

        return redirect()->route('posts.show', $id)
            ->with('success', 'Post updated successfully!');
    }

    public function destroy(int $id)
    {
        $posts = session('posts', $this->getDefaultPosts());
        $postIndex = null;

        foreach ($posts as $index => $item) {
            if ($item['id'] == $id) {
                $postIndex = $index;
                break;
            }
        }

        if ($postIndex === null) {
            abort(404, 'Post not found.');
        }

        unset($posts[$postIndex]);

        session(['posts' => array_values($posts)]);

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }

    private function getDefaultPosts()
    {
        return [
            [
                'id' => 1,
                'title' => 'First Post',
                'description' => 'Some description',
                'created_at' => '2026-03-11 10:00:00',
                'creator' => [
                    'name'       => 'Ahmed',
                    'email'      => 'ahmed@gmail.com',
                    'created_at' => '2024-09-01 08:00:00',
                ],
            ],
            [
                'id' => 2,
                'title' => 'Second Post',
                'description' => 'Some description 2',
                'created_at' => '2026-03-11 10:00:00',
                'creator' => [
                    'name'       => 'Mohamed',
                    'email'      => 'mohamed@gmail.com',
                    'created_at' => '2024-09-01 08:00:00',
                ],
            ],
        ];
    }
}
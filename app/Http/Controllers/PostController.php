<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    private static array $posts = [
        [
            'id' => 1,
            'title' => 'Getting Started with Laravel',
            'content' => 'Laravel makes building web applications clean and simple.',
        ],
        [
            'id' => 2,
            'title' => 'Why Routing Matters',
            'content' => 'Routes define how users move through your application pages.',
        ],
        [
            'id' => 3,
            'title' => 'Blade Basics',
            'content' => 'Blade lets you write readable templates with minimal PHP code.',
        ],
    ];

    public function index()
    {
        return view('posts.index', ['posts' => self::$posts]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function show(string $id)
    {
        $post = collect(self::$posts)->firstWhere('id', (int) $id);

        abort_unless($post, 404);

        return view('posts.show', ['post' => $post]);
    }

    public function edit(string $id)
    {
        $post = collect(self::$posts)->firstWhere('id', (int) $id);

        abort_unless($post, 404);

        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, string $id)
    {
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(string $id)
    {
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post deleted successfully.');
    }
}

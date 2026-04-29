<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

$posts = [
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

Route::get('/posts', function () use ($posts) {
    return view('posts.index', compact('posts'));
})->name('posts.index');

Route::get('/posts/create', function () {
    return view('posts.create');
})->name('posts.create');

Route::get('/posts/{id}', function ($id) use ($posts) {
    $post = collect($posts)->firstWhere('id', (int) $id);

    abort_unless($post, 404);

    return view('posts.show')->with('post', $post);
})->whereNumber('id')->name('posts.show');

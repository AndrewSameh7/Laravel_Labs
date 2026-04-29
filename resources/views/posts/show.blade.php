<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <main class="mx-auto max-w-2xl px-4 py-10">
        <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="mb-3 text-3xl font-bold">{{ $post->title }}</h1>

            @if ($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="mb-4 h-64 w-full rounded-lg object-cover">
            @endif

            <p class="mb-1 text-sm text-slate-500">Post ID: {{ $post->id }}</p>
            <p class="mb-1 text-sm text-slate-500">Creator: {{ $post->creator?->name ?? 'Unknown user' }}</p>
            <p class="mb-4 text-sm text-slate-500">Created: {{ $post->created_at->format('M d, Y h:i A') }}</p>
            <p class="mb-6 leading-7 text-slate-700">{{ $post->description }}</p>

            <div class="flex items-center gap-3">
                <a href="{{ route('posts.edit', $post->id) }}" class="rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-700 hover:bg-amber-100">Edit Post</a>
                <a href="{{ route('posts.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back to All Posts</a>
            </div>
        </article>
    </main>
</body>
</html>


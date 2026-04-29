<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <main class="mx-auto max-w-4xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-3xl font-bold">All Posts</h1>
            <a href="{{ route('posts.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create New Post</a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700">
                <p class="font-semibold">Please fix the following errors:</p>
                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-4">
            @foreach ($posts as $post)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="mb-3 h-48 w-full rounded-lg object-cover">
                    @endif

                    <h2 class="mb-2 text-xl font-semibold">{{ $post->title }}</h2>
                    <p class="mb-2 text-slate-600">{{ $post->description }}</p>
                    <p class="mb-1 text-sm text-slate-500">Creator: {{ $post->creator?->name ?? 'Unknown user' }}</p>
                    <p class="mb-4 text-sm text-slate-500">Created: {{ $post->created_at->format('M d, Y h:i A') }}</p>

                    @if ($post->trashed())
                        <p class="mb-4 inline-flex rounded-md border border-amber-200 bg-amber-50 px-2 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700">Deleted</p>
                    @endif

                    <div class="flex items-center gap-2">
                        @if (! $post->trashed())
                            <a href="{{ route('posts.show', $post->id) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-100">Show</a>
                            <a href="{{ route('posts.edit', $post->id) }}" class="rounded-md border border-amber-300 bg-amber-50 px-3 py-1.5 text-sm text-amber-700 hover:bg-amber-100">Edit</a>

                            <form method="POST" action="{{ route('posts.destroy', $post->id) }}" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-3 py-1.5 text-sm text-rose-700 hover:bg-rose-100">Delete</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('posts.restore', $post->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-md border border-emerald-300 bg-emerald-50 px-3 py-1.5 text-sm text-emerald-700 hover:bg-emerald-100">Restore</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    </main>
</body>
</html>

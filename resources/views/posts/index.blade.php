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

        <div class="space-y-4">
            @foreach ($posts as $post)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-2 text-xl font-semibold">{{ $post['title'] }}</h2>
                    <p class="mb-4 text-slate-600">{{ $post['content'] }}</p>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('posts.show', $post['id']) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-100">Show</a>
                        <a href="{{ route('posts.edit', $post['id']) }}" class="rounded-md border border-amber-300 bg-amber-50 px-3 py-1.5 text-sm text-amber-700 hover:bg-amber-100">Edit</a>

                        <form method="POST" action="{{ route('posts.destroy', $post['id']) }}" onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-md border border-rose-300 bg-rose-50 px-3 py-1.5 text-sm text-rose-700 hover:bg-rose-100">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>

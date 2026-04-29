<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <main class="mx-auto max-w-2xl px-4 py-10">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="mb-6 text-2xl font-bold">Edit Post</h1>

            <form method="POST" action="{{ route('posts.update', $post['id']) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="mb-1 block text-sm font-medium">Title</label>
                    <input type="text" id="title" name="title" value="{{ $post['title'] }}" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>

                <div>
                    <label for="content" class="mb-1 block text-sm font-medium">Content</label>
                    <textarea id="content" name="content" rows="6" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ $post['content'] }}</textarea>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Post</button>
                    <a href="{{ route('posts.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back to All Posts</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>


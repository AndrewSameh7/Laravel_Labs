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

            <form method="POST" action="{{ route('posts.update', $post->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="mb-1 block text-sm font-medium">Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium">Description</label>
                    <textarea id="description" name="description" rows="6" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description', $post->description) }}</textarea>
                </div>

                <div>
                    <label for="user_id" class="mb-1 block text-sm font-medium">Creator</label>
                    <select id="user_id" name="user_id" class="w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        <option value="">Select a creator</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((int) old('user_id', $post->user_id) === $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="image" class="mb-1 block text-sm font-medium">Post Image</label>

                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Current post image" class="mb-3 h-40 w-full rounded-md object-cover">
                    @endif

                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/*" class="w-full rounded-md border border-slate-300 px-3 py-2 file:mr-3 file:rounded file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm hover:file:bg-slate-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <p class="mt-1 text-xs text-slate-500">Leave empty to keep the current image.</p>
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


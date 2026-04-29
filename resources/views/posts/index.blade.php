<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>
</head>
<body>
    <h1>All Posts</h1>

    <p>
        <a href="{{ route('posts.create') }}">Create New Post</a>
    </p>

    <ul>
        @foreach ($posts as $post)
            <li>
                <a href="{{ route('posts.show', $post['id']) }}">{{ $post['title'] }}</a>
            </li>
        @endforeach
    </ul>
</body>
</html>

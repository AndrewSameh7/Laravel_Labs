<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post['title'] }}</title>
</head>
<body>
    <h1>{{ $post['title'] }}</h1>

    <p><strong>Post ID:</strong> {{ $post['id'] }}</p>
    <p>{{ $post['content'] }}</p>

    <p>
        <a href="{{ route('posts.index') }}">Back to All Posts</a>
    </p>
</body>
</html>

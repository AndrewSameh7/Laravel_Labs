<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
</head>
<body>
    <h1>Create a New Post</h1>

    <form>
        <div>
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title" placeholder="Enter post title">
        </div>

        <br>

        <div>
            <label for="content">Content</label><br>
            <textarea id="content" name="content" rows="6" cols="40" placeholder="Write your post content"></textarea>
        </div>

        <br>

        <button type="submit">Save Post</button>
    </form>

    <p>
        <a href="{{ route('posts.index') }}">Back to All Posts</a>
    </p>
</body>
</html>

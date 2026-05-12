<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
</head>
<body>
    <h1>Edit Post</h1>
    <form method="POST" action="{{ route('posts.update', $post->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Title</label>
            <input type="text" name="title" value="{{ $post->title }}" required>
        </div>
        <div>
            <label>Content</label>
            <textarea name="content" required>{{ $post->content }}</textarea>
        </div>
        <button type="submit">Update</button>
        <a href="{{ route('posts.index') }}">Back</a>
    </form>
</body>
</html>
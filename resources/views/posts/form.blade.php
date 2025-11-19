<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Form</title>
    <style>
        body { font-family: sans-serif; margin: 2em; color: #333; background-color: #f4f4f9; }
        h1 { color: #0056b3; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 2em; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1.5em; }
        label { display: block; margin-bottom: .5em; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: .8em; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { resize: vertical; min-height: 120px; }
        .btn { display: inline-block; padding: 0.8em 1.2em; background-color: #28a745; color: white; text-decoration: none; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn:hover { background-color: #218838; }
        .alert-danger { background-color: #f8d7da; color: #721c24; padding: 1em; margin-bottom: 1em; border: 1px solid #f5c6cb; border-radius: 5px; }
        .back-link { display: block; margin-top: 2em; color: #0056b3; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Create a New Post</h1>

        @if ($errors->any())
            <div class="alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required>
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea name="content" id="content" required>{{ old('content', $post->content) }}</textarea>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="borrador" @selected(old('status', $post->status) == 'borrador')>Draft</option>
                    <option value="publicado" @selected(old('status', $post->status) == 'publicado')>Published</option>
                </select>
            </div>

            <button type="submit" class="btn">Save Post</button>
        </form>

        <a href="{{ route('posts.index') }}" class="back-link">&larr; Back to all posts</a>
    </div>
</body>
</html>

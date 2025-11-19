<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
    {{-- Simple styling --}}
    <style>
        body { font-family: sans-serif; margin: 2em; color: #333; background-color: #f4f4f9; }
        h1 { color: #0056b3; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 2em; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .post { border: 1px solid #ddd; padding: 1.5em; margin-bottom: 1.5em; border-radius: 5px; background-color: #fff; }
        .post h2 { margin-top: 0; color: #0056b3; }
        .post p { line-height: 1.6; }
        .post small { color: #666; }
        .create-link { display: inline-block; margin-bottom: 2em; padding: 0.8em 1.2em; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .create-link:hover { background-color: #218838; }
        .alert { padding: 1em; margin-bottom: 1em; border-radius: 5px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .no-posts { color: #888; }
    </style>
</head>
<body>
    <div class="container">
        <h1>List of Posts</h1>

        <a href="{{ route('posts.create') }}" class="create-link">Create New Post</a>

        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        @forelse ($posts as $post)
            <div class="post">
                <h2>{{ $post->title }}</h2>
                <p>{{ $post->content }}</p>
                <hr>
                <small>Status: {{ $post->status }}</small>
            </div>
        @empty
            <p class="no-posts">No posts found.</p>
        @endforelse
    </div>
</body>
</html>

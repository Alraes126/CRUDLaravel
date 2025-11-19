<?php

namespace App\Services\Post;

use App\Models\Post;

class PostService
{
    /**
     * Get all posts.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return Post::all();
    }

    /**
     * Store a new post.
     *
     * @param array $data
     * @return \App\Models\Post
     */
    public function store(array $data)
    {
        return Post::create($data);
    }
}

<?php

namespace App\Services;

use App\Models\BlogPost;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogService
{
    public function getPublishedPosts()
    {
        return BlogPost::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->get();
    }

    public function getAllPosts()
    {
        return BlogPost::orderBy('created_at', 'desc')->get();
    }

    public function createPost(array $data): BlogPost
    {
        $data['slug'] = Str::slug($data['title']);
        
        if (isset($data['cover'])) {
            $data['cover_image'] = $data['cover']->store('blog', 'public');
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        return BlogPost::create($data);
    }

    public function updatePost(BlogPost $post, array $data): BlogPost
    {
        $data['slug'] = Str::slug($data['title']);

        if (isset($data['cover'])) {
            if ($post->cover_image) {
                Storage::disk('public')->delete($post->cover_image);
            }
            $data['cover_image'] = $data['cover']->store('blog', 'public');
        }

        if ($data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        } elseif ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        $post->update($data);
        return $post;
    }

    public function deletePost(BlogPost $post): bool
    {
        if ($post->cover_image) {
            Storage::disk('public')->delete($post->cover_image);
        }
        return $post->delete();
    }
}

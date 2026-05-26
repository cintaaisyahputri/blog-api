<?php

namespace App\Actions\Blog;

use App\Models\Blog;
use Illuminate\Support\Str;

class CreateBlogAction
{
    public function execute(array $data, int $userId): Blog
    {
        $data['user_id'] = $userId;
        $data['slug'] = Str::slug($data['title']);

        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('blogs', 'public');
        }

        return Blog::create($data);
    }
}
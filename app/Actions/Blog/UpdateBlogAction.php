<?php

namespace App\Actions\Blog;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateBlogAction
{
    public function execute(Blog $blog, array $data): Blog
    {
        $data['slug'] = Str::slug($data['title']);

        if (isset($data['image'])) {
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $data['image']->store('blogs', 'public');
        }

        $blog->update($data);
        return $blog;
    }
}
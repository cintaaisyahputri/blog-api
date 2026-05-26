<?php

namespace App\Actions\Blog;

use App\Models\Blog;
use Illuminate\Support\Facades\Storage;

class DeleteBlogAction
{
    public function execute(Blog $blog): void
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }
        $blog->delete();
    }
}
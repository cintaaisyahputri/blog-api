<?php

namespace App\Services;

use App\Actions\Blog\CreateBlogAction;
use App\Actions\Blog\UpdateBlogAction;
use App\Actions\Blog\DeleteBlogAction;
use App\Models\Blog;

class BlogService
{
    public function __construct(
        private CreateBlogAction $createAction,
        private UpdateBlogAction $updateAction,
        private DeleteBlogAction $deleteAction
    ) {}

    public function create(array $data, int $userId): Blog
    {
        return $this->createAction->execute($data, $userId);
    }

    public function update(Blog $blog, array $data): Blog
    {
        return $this->updateAction->execute($blog, $data);
    }

    public function delete(Blog $blog): void
    {
        $this->deleteAction->execute($blog);
    }
}
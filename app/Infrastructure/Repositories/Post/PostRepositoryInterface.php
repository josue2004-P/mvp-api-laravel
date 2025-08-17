<?php
namespace App\Infrastructure\Repositories\Post;

use App\Domain\Entities\Post;

interface PostRepositoryInterface
{
    public function save(Post $post): Post;
    public function update(Post $post): Post;
    public function delete(int $id): void;
    public function findAll(): array;
    public function findById(int $id): ?Post;
}
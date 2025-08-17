<?php

namespace App\Application\UseCases\Post;

use App\Infrastructure\Repositories\Post\PostRepositoryInterface;

class DeletePostUseCase
{
    public function __construct(private PostRepositoryInterface $postRepository) {}

    public function execute(int $id): void
    {
        $this->postRepository->delete($id);
    }
}

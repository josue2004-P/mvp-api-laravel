<?php

namespace App\Application\UseCases\Post;

use App\Infrastructure\Repositories\Post\PostRepositoryInterface;

class ListPostsUseCase
{
    public function __construct(private PostRepositoryInterface $postRepository) {}

    public function execute(): array
    {
        return $this->postRepository->findAll();
    }
}
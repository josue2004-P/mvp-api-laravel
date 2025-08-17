<?php

namespace App\Application\UseCases\Post;

use App\Domain\Entities\Post;
use App\Infrastructure\Repositories\Post\PostRepositoryInterface;

class CreatePostUseCase
{
    public function __construct(private PostRepositoryInterface $postRepository) {}

    public function execute(string $titulo, string $contenido): Post
    {
        $post = new Post(null, $titulo, $contenido);
        return $this->postRepository->save($post);
    }
}
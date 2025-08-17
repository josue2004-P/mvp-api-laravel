<?php

namespace App\Application\UseCases\Post;

use App\Domain\Entities\Post;
use App\Infrastructure\Repositories\Post\PostRepositoryInterface;

class UpdatePostUseCase
{
    public function __construct(private PostRepositoryInterface $postRepository) {}

    public function execute(int $id, string $titulo, string $contenido): Post
    {
        $post = $this->postRepository->findById($id);
        if (!$post) throw new \Exception("Post not found");

        $post->update($titulo, $contenido);
        return $this->postRepository->update($post);
    }
}

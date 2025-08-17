<?php

namespace App\Infrastructure\Repositories\Post;

use App\Domain\Entities\Post;
use Illuminate\Support\Facades\DB;

class PostRepository implements PostRepositoryInterface
{
    public function save(Post $post): Post
    {
        $id = DB::table('posts')->insertGetId([
            'titulo' => $post->titulo,
            'contenido' => $post->contenido,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $post->id = $id;
        return $post;
    }

    public function update(Post $post): Post
    {
        DB::table('posts')->where('id', $post->id)->update([
            'titulo' => $post->titulo,
            'contenido' => $post->contenido,
            'updated_at' => now(),
        ]);

        return $post;
    }

    public function delete(int $id): void
    {
        DB::table('posts')->where('id', $id)->delete();
    }

    public function findAll(): array
    {
        return DB::table('posts')
            ->get()
            ->map(fn($p) => new Post($p->id, $p->titulo, $p->contenido))
            ->toArray();
    }

    public function findById(int $id): ?Post
    {
        $p = DB::table('posts')->where('id', $id)->first();
        return $p ? new Post($p->id, $p->titulo, $p->contenido) : null;
    }
}

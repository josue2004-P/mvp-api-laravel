<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Application\UseCases\Post\CreatePostUseCase;
use App\Application\UseCases\Post\UpdatePostUseCase;
use App\Application\UseCases\Post\DeletePostUseCase;
use App\Application\UseCases\Post\ListPostsUseCase;

class PostController extends Controller
{
    public function index(ListPostsUseCase $useCase)
    {
        return response()->json($useCase->execute());
    }

    public function store(Request $request, CreatePostUseCase $useCase)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
        ]);

        $post = $useCase->execute($request->titulo, $request->contenido);
        return response()->json($post, 201);
    }

    public function update(Request $request, int $id, UpdatePostUseCase $useCase)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string',
        ]);

        $post = $useCase->execute($id, $request->titulo, $request->contenido);
        return response()->json($post);
    }

    public function destroy(int $id, DeletePostUseCase $useCase)
    {
        $useCase->execute($id);
        return response()->json(['message' => 'Post deleted']);
    }
}

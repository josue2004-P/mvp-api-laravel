<?php

namespace App\Domain\Entities;

class Post
{
    public function __construct(
        public ?int $id,
        public string $titulo,
        public string $contenido
    ) {}

    public function update(string $titulo, string $contenido)
    {
        $this->titulo = $titulo;
        $this->contenido = $contenido;
    }
}

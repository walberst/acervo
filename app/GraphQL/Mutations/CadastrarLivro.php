<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Livro;
use App\Models\Tag;
use App\Search\LivroIndexador;

class CadastrarLivro
{
    public function __construct(
        private readonly LivroIndexador $indexador,
    ) {
    }

    /** @param  array{input: array{titulo: string, autor: string, isbn: string, tags: string[]}}  $args */
    public function __invoke(mixed $root, array $args): Livro
    {
        $input = $args['input'];

        $livro = Livro::create([
            'titulo' => $input['titulo'],
            'autor' => $input['autor'],
            'isbn' => $input['isbn'],
        ]);

        $tagIds = array_map(
            static fn (string $nome): int => Tag::firstOrCreate(['nome' => $nome])->id,
            $input['tags'],
        );
        $livro->tags()->sync($tagIds);

        $livro->load('tags');
        $this->indexador->indexar($livro);

        return $livro;
    }
}

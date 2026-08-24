<?php declare(strict_types=1);

namespace App\Search;

use App\Models\Livro;
use Elastic\Elasticsearch\Client;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Mantem o indice do Elasticsearch em sincronia com a tabela livros. Falhas de
 * indexacao nao devem quebrar a operacao principal (cadastro/edicao do livro),
 * por isso todo erro aqui vira log e nao excecao propagada.
 */
class LivroIndexador
{
    public function __construct(
        private readonly Client $cliente,
    ) {
    }

    private function indice(): string
    {
        return config('acervo.elasticsearch.indice_livros');
    }

    public function indexar(Livro $livro): void
    {
        try {
            $this->cliente->index([
                'index' => $this->indice(),
                'id' => (string) $livro->id,
                'body' => $this->documento($livro),
            ]);
        } catch (Throwable $e) {
            Log::warning('Falha ao indexar livro no Elasticsearch', [
                'livro_id' => $livro->id,
                'erro' => $e->getMessage(),
            ]);
        }
    }

    public function remover(int $livroId): void
    {
        try {
            $this->cliente->delete([
                'index' => $this->indice(),
                'id' => (string) $livroId,
            ]);
        } catch (Throwable $e) {
            Log::warning('Falha ao remover livro do Elasticsearch', [
                'livro_id' => $livroId,
                'erro' => $e->getMessage(),
            ]);
        }
    }

    /** @return array<string, mixed> */
    private function documento(Livro $livro): array
    {
        return [
            'titulo' => $livro->titulo,
            'autor' => $livro->autor,
            'isbn' => $livro->isbn,
            'tags' => $livro->tags->pluck('nome')->all(),
        ];
    }

    /**
     * Reindexa a base inteira. Usado pelo comando artisan livros:reindex
     * quando o indice e criado do zero ou fica dessincronizado.
     */
    public function reindexarTodos(): int
    {
        $total = 0;

        Livro::with('tags')->chunk(200, function ($livros) use (&$total): void {
            $operacoes = [];

            foreach ($livros as $livro) {
                $operacoes[] = ['index' => ['_index' => $this->indice(), '_id' => (string) $livro->id]];
                $operacoes[] = $this->documento($livro);
                $total++;
            }

            if ($operacoes !== []) {
                $this->cliente->bulk(['body' => $operacoes]);
            }
        });

        return $total;
    }
}

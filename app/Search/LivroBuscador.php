<?php declare(strict_types=1);

namespace App\Search;

use App\Models\Livro;
use Elastic\Elasticsearch\Client;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Busca full-text de livros. Tenta Elasticsearch primeiro (relevancia por
 * titulo/autor/tags); se o cluster estiver fora do ar, cai para um LIKE no
 * MySQL para o sistema continuar utilizavel (com relevancia mais pobre).
 */
class LivroBuscador
{
    public function __construct(
        private readonly Client $cliente,
    ) {
    }

    public function buscar(string $termo, int $pagina, int $porPagina): LengthAwarePaginator
    {
        try {
            return $this->buscarNoElasticsearch($termo, $pagina, $porPagina);
        } catch (Throwable $e) {
            Log::warning('Elasticsearch indisponivel, usando fallback via MySQL', [
                'erro' => $e->getMessage(),
            ]);

            return $this->buscarViaFallback($termo, $pagina, $porPagina);
        }
    }

    private function buscarNoElasticsearch(string $termo, int $pagina, int $porPagina): LengthAwarePaginator
    {
        $resposta = $this->cliente->search([
            'index' => config('acervo.elasticsearch.indice_livros'),
            'body' => [
                'from' => ($pagina - 1) * $porPagina,
                'size' => $porPagina,
                'query' => [
                    'multi_match' => [
                        'query' => $termo,
                        'fields' => ['titulo^3', 'autor^2', 'tags'],
                        'fuzziness' => 'AUTO',
                    ],
                ],
            ],
        ])->asArray();

        $total = $resposta['hits']['total']['value'] ?? 0;
        $ids = array_map(static fn (array $hit): int => (int) $hit['_id'], $resposta['hits']['hits']);

        $livrosPorId = Livro::with('tags', 'exemplares')->whereIn('id', $ids)->get()->keyBy('id');
        $livrosOrdenados = new Collection(array_values(array_filter(array_map(
            static fn (int $id) => $livrosPorId->get($id),
            $ids,
        ))));

        return new LengthAwarePaginator($livrosOrdenados, $total, $porPagina, $pagina);
    }

    private function buscarViaFallback(string $termo, int $pagina, int $porPagina): LengthAwarePaginator
    {
        $query = Livro::with('tags', 'exemplares')
            ->where(function ($q) use ($termo): void {
                $q->where('titulo', 'like', "%{$termo}%")
                    ->orWhere('autor', 'like', "%{$termo}%")
                    ->orWhereHas('tags', function ($tagQuery) use ($termo): void {
                        $tagQuery->where('nome', 'like', "%{$termo}%");
                    });
            });

        return $query->paginate($porPagina, ['*'], 'page', $pagina);
    }
}

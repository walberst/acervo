<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Livro;
use App\Search\LivroBuscador;
use Illuminate\Contracts\Pagination\Paginator;

/**
 * Resolver customizado usado pelo @paginate(resolver: ...) do campo `livros`.
 * Sem termo de busca, lista o acervo ordenado por titulo; com termo, delega ao
 * LivroBuscador (Elasticsearch com fallback em MySQL).
 */
class BuscarLivros
{
    public function __construct(
        private readonly LivroBuscador $buscador,
    ) {
    }

    /** @param  array{busca?: string|null, page?: int, first: int}  $args */
    public function __invoke(mixed $root, array $args): Paginator
    {
        $termo = trim($args['busca'] ?? '');
        $pagina = $args['page'] ?? 1;
        $porPagina = $args['first'];

        if ($termo === '') {
            return Livro::with('tags', 'exemplares')
                ->orderBy('titulo')
                ->paginate($porPagina, ['*'], 'page', $pagina);
        }

        return $this->buscador->buscar($termo, $pagina, $porPagina);
    }
}

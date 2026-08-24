<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Models\Emprestimo;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Carbon;

class ListarEmprestimosAtrasados
{
    /** @param  array{page?: int, first: int}  $args */
    public function __invoke(mixed $root, array $args): Paginator
    {
        return Emprestimo::with('usuario', 'exemplar.livro')
            ->whereNull('data_devolucao')
            ->whereDate('data_prevista_devolucao', '<', Carbon::now())
            ->orderBy('data_prevista_devolucao')
            ->paginate($args['first'], ['*'], 'page', $args['page'] ?? 1);
    }
}

<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Emprestimo;
use App\Services\EmprestimoService;

class DevolverExemplar
{
    public function __construct(
        private readonly EmprestimoService $emprestimoService,
    ) {
    }

    /** @param  array{emprestimoId: string}  $args */
    public function __invoke(mixed $root, array $args): Emprestimo
    {
        $emprestimo = Emprestimo::findOrFail($args['emprestimoId']);

        return $this->emprestimoService->devolverExemplar($emprestimo);
    }
}

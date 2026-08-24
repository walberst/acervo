<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Emprestimo;
use App\Models\Exemplar;
use App\Models\Usuario;
use App\Services\EmprestimoService;

class RealizarEmprestimo
{
    public function __construct(
        private readonly EmprestimoService $emprestimoService,
    ) {
    }

    /** @param  array{usuarioId: string, exemplarId: string}  $args */
    public function __invoke(mixed $root, array $args): Emprestimo
    {
        $usuario = Usuario::findOrFail($args['usuarioId']);
        $exemplar = Exemplar::findOrFail($args['exemplarId']);

        return $this->emprestimoService->realizarEmprestimo($usuario, $exemplar);
    }
}

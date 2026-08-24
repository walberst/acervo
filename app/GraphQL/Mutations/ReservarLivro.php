<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Livro;
use App\Models\Reserva;
use App\Models\Usuario;
use App\Services\ReservaService;

class ReservarLivro
{
    public function __construct(
        private readonly ReservaService $reservaService,
    ) {
    }

    /** @param  array{usuarioId: string, livroId: string}  $args */
    public function __invoke(mixed $root, array $args): Reserva
    {
        $usuario = Usuario::findOrFail($args['usuarioId']);
        $livro = Livro::findOrFail($args['livroId']);

        return $this->reservaService->reservar($usuario, $livro);
    }
}

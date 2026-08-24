<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Reserva;
use App\Services\ReservaService;

class CancelarReserva
{
    public function __construct(
        private readonly ReservaService $reservaService,
    ) {
    }

    /** @param  array{reservaId: string}  $args */
    public function __invoke(mixed $root, array $args): Reserva
    {
        $reserva = Reserva::findOrFail($args['reservaId']);

        return $this->reservaService->cancelar($reserva);
    }
}

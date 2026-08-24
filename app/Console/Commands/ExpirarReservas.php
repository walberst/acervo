<?php declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\StatusReserva;
use App\Models\Reserva;
use App\Services\ReservaService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class ExpirarReservas extends Command
{
    protected $signature = 'reservas:expirar';

    protected $description = 'Expira reservas notificadas cujo prazo de retirada venceu e repassa o exemplar ao proximo da fila';

    public function handle(ReservaService $reservaService): int
    {
        $prazoDias = (int) config('acervo.prazo_retirada_reserva_dias');
        $limite = Carbon::now()->subDays($prazoDias);

        $reservasVencidas = Reserva::where('status', StatusReserva::Notificada)
            ->where('notificada_em', '<=', $limite)
            ->get();

        foreach ($reservasVencidas as $reserva) {
            $exemplar = $reserva->exemplar;
            $reserva->update(['status' => StatusReserva::Expirada]);

            if ($exemplar !== null) {
                $reservaService->encaminharParaProximoDaFila($exemplar);
            }
        }

        $this->info("{$reservasVencidas->count()} reserva(s) expirada(s).");

        return self::SUCCESS;
    }
}

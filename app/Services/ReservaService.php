<?php declare(strict_types=1);

namespace App\Services;

use App\Enums\StatusExemplar;
use App\Enums\StatusReserva;
use App\Exceptions\Dominio\ReservaDesnecessariaException;
use App\Exceptions\Dominio\ReservaDuplicadaException;
use App\Exceptions\Dominio\ReservaNaoCancelavelException;
use App\Models\Exemplar;
use App\Models\Livro;
use App\Models\Reserva;
use App\Models\Usuario;
use Illuminate\Support\Carbon;
use Nuwave\Lighthouse\Execution\Utils\Subscription;

class ReservaService
{
    public function reservar(Usuario $usuario, Livro $livro): Reserva
    {
        if ($livro->temExemplarDisponivel()) {
            throw new ReservaDesnecessariaException();
        }

        $possuiReservaAtiva = $livro->reservas()
            ->where('usuario_id', $usuario->id)
            ->whereIn('status', [StatusReserva::EmEspera->value, StatusReserva::Notificada->value])
            ->exists();

        if ($possuiReservaAtiva) {
            throw new ReservaDuplicadaException();
        }

        return Reserva::create([
            'usuario_id' => $usuario->id,
            'livro_id' => $livro->id,
            'status' => StatusReserva::EmEspera->value,
        ]);
    }

    public function cancelar(Reserva $reserva): Reserva
    {
        if (! in_array($reserva->status, [StatusReserva::EmEspera->value, StatusReserva::Notificada->value], true)) {
            throw new ReservaNaoCancelavelException();
        }

        $exemplarParaLiberar = $reserva->status === StatusReserva::Notificada->value
            ? $reserva->exemplar
            : null;

        $reserva->update(['status' => StatusReserva::Cancelada->value]);

        if ($exemplarParaLiberar !== null) {
            $this->encaminharParaProximoDaFila($exemplarParaLiberar);
        }

        return $reserva->fresh();
    }

    /**
     * Um exemplar acabou de ficar livre (devolvido ou reserva cancelada).
     * Se houver alguem esperando na fila daquele livro, reserva o exemplar
     * para o proximo e dispara a subscription; senao, libera para emprestimo
     * imediato de qualquer usuario.
     */
    public function encaminharParaProximoDaFila(Exemplar $exemplar): void
    {
        $proximaReserva = Reserva::where('livro_id', $exemplar->livro_id)
            ->where('status', StatusReserva::EmEspera->value)
            ->orderBy('created_at')
            ->first();

        if ($proximaReserva === null) {
            $exemplar->update(['status' => StatusExemplar::Disponivel->value]);

            return;
        }

        $exemplar->update(['status' => StatusExemplar::Reservado->value]);

        $proximaReserva->update([
            'status' => StatusReserva::Notificada->value,
            'exemplar_id' => $exemplar->id,
            'notificada_em' => Carbon::now(),
        ]);

        Subscription::broadcast('reservaDisponivel', $proximaReserva->fresh());
    }
}

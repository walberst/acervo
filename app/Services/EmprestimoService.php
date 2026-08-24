<?php declare(strict_types=1);

namespace App\Services;

use App\Enums\StatusExemplar;
use App\Exceptions\Dominio\EmprestimoJaDevolvidoException;
use App\Exceptions\Dominio\ExemplarIndisponivelException;
use App\Exceptions\Dominio\LimiteEmprestimosExcedidoException;
use App\Models\Emprestimo;
use App\Models\Exemplar;
use App\Models\Usuario;
use Illuminate\Support\Carbon;

class EmprestimoService
{
    public function __construct(
        private readonly ReservaService $reservaService,
    ) {
    }

    public function realizarEmprestimo(Usuario $usuario, Exemplar $exemplar): Emprestimo
    {
        $limite = (int) config('acervo.limite_emprestimos_simultaneos');

        if ($usuario->emprestimosAtivos()->count() >= $limite) {
            throw new LimiteEmprestimosExcedidoException($limite);
        }

        if ($exemplar->status !== StatusExemplar::Disponivel->value) {
            throw new ExemplarIndisponivelException();
        }

        $retirada = Carbon::now();
        $prazoDias = (int) config('acervo.prazo_emprestimo_dias');

        $emprestimo = Emprestimo::create([
            'usuario_id' => $usuario->id,
            'exemplar_id' => $exemplar->id,
            'data_retirada' => $retirada,
            'data_prevista_devolucao' => $retirada->copy()->addDays($prazoDias),
        ]);

        $exemplar->update(['status' => StatusExemplar::Emprestado->value]);

        return $emprestimo;
    }

    public function devolverExemplar(Emprestimo $emprestimo): Emprestimo
    {
        if (! $emprestimo->estaAtivo()) {
            throw new EmprestimoJaDevolvidoException();
        }

        $devolucao = Carbon::now();
        $diasAtraso = $emprestimo->diasDeAtraso($devolucao);
        $multa = $this->calcularMulta($diasAtraso);

        $emprestimo->update([
            'data_devolucao' => $devolucao,
            'valor_multa' => $multa,
        ]);

        $this->reservaService->encaminharParaProximoDaFila($emprestimo->exemplar);

        return $emprestimo->fresh();
    }

    private function calcularMulta(int $diasAtraso): float
    {
        if ($diasAtraso <= 0) {
            return 0.0;
        }

        $valorPorDia = (float) config('acervo.multa_valor_por_dia');
        $teto = (float) config('acervo.multa_valor_teto');

        return min($diasAtraso * $valorPorDia, $teto);
    }
}

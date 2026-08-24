<?php declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Emprestimo;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EmprestimoDiasAtrasoTest extends TestCase
{
    public function test_sem_atraso_retorna_zero(): void
    {
        $emprestimo = new Emprestimo(['data_prevista_devolucao' => Carbon::parse('2026-01-20')]);

        $this->assertSame(0, $emprestimo->diasDeAtraso(Carbon::parse('2026-01-20')));
        $this->assertSame(0, $emprestimo->diasDeAtraso(Carbon::parse('2026-01-15')));
    }

    public function test_calcula_dias_de_atraso_corretamente(): void
    {
        $emprestimo = new Emprestimo(['data_prevista_devolucao' => Carbon::parse('2026-01-20')]);

        $this->assertSame(5, $emprestimo->diasDeAtraso(Carbon::parse('2026-01-25')));
    }
}

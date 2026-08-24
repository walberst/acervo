<?php declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\StatusExemplar;
use App\Enums\StatusReserva;
use App\Exceptions\Dominio\EmprestimoJaDevolvidoException;
use App\Exceptions\Dominio\ExemplarIndisponivelException;
use App\Exceptions\Dominio\LimiteEmprestimosExcedidoException;
use App\Models\Emprestimo;
use App\Models\Exemplar;
use App\Models\Reserva;
use App\Models\Usuario;
use App\Services\EmprestimoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EmprestimoServiceTest extends TestCase
{
    use RefreshDatabase;

    private EmprestimoService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(EmprestimoService::class);
    }

    public function test_realiza_emprestimo_e_marca_exemplar_como_emprestado(): void
    {
        $usuario = Usuario::factory()->create();
        $exemplar = Exemplar::factory()->create(['status' => StatusExemplar::Disponivel->value]);

        $emprestimo = $this->service->realizarEmprestimo($usuario, $exemplar);

        $this->assertSame($usuario->id, $emprestimo->usuario_id);
        $this->assertSame($exemplar->id, $emprestimo->exemplar_id);
        $this->assertNull($emprestimo->data_devolucao);
        $this->assertSame(StatusExemplar::Emprestado->value, $exemplar->fresh()->status);
    }

    public function test_nao_permite_emprestimo_de_exemplar_indisponivel(): void
    {
        $usuario = Usuario::factory()->create();
        $exemplar = Exemplar::factory()->create(['status' => StatusExemplar::Emprestado->value]);

        $this->expectException(ExemplarIndisponivelException::class);

        $this->service->realizarEmprestimo($usuario, $exemplar);
    }

    public function test_nao_permite_ultrapassar_limite_de_emprestimos_simultaneos(): void
    {
        config(['acervo.limite_emprestimos_simultaneos' => 2]);

        $usuario = Usuario::factory()->create();
        Emprestimo::factory()->count(2)->create(['usuario_id' => $usuario->id]);

        $novoExemplar = Exemplar::factory()->create(['status' => StatusExemplar::Disponivel->value]);

        $this->expectException(LimiteEmprestimosExcedidoException::class);

        $this->service->realizarEmprestimo($usuario, $novoExemplar);
    }

    public function test_devolucao_no_prazo_nao_gera_multa(): void
    {
        $emprestimo = Emprestimo::factory()->create([
            'data_retirada' => Carbon::now()->subDays(5),
            'data_prevista_devolucao' => Carbon::now()->addDays(9),
            'exemplar_id' => Exemplar::factory()->create(['status' => StatusExemplar::Emprestado->value])->id,
        ]);

        $devolvido = $this->service->devolverExemplar($emprestimo);

        $this->assertNotNull($devolvido->data_devolucao);
        $this->assertEquals(0, $devolvido->valor_multa);
    }

    public function test_devolucao_atrasada_calcula_multa_respeitando_teto(): void
    {
        config([
            'acervo.multa_valor_por_dia' => 1.00,
            'acervo.multa_valor_teto' => 10.00,
        ]);

        $emprestimo = Emprestimo::factory()->create([
            'data_retirada' => Carbon::now()->subDays(30),
            'data_prevista_devolucao' => Carbon::now()->subDays(20), // 20 dias de atraso
            'exemplar_id' => Exemplar::factory()->create(['status' => StatusExemplar::Emprestado->value])->id,
        ]);

        $devolvido = $this->service->devolverExemplar($emprestimo);

        // 20 dias de atraso * R$1,00 estouraria o teto de R$10,00.
        $this->assertEquals(10.00, $devolvido->valor_multa);
    }

    public function test_nao_permite_devolver_emprestimo_ja_devolvido(): void
    {
        $emprestimo = Emprestimo::factory()->devolvido()->create();

        $this->expectException(EmprestimoJaDevolvidoException::class);

        $this->service->devolverExemplar($emprestimo);
    }

    public function test_devolucao_notifica_proximo_da_fila_de_reserva(): void
    {
        $exemplar = Exemplar::factory()->create(['status' => StatusExemplar::Emprestado->value]);
        $emprestimo = Emprestimo::factory()->create(['exemplar_id' => $exemplar->id]);

        $reserva = Reserva::factory()->create([
            'livro_id' => $exemplar->livro_id,
            'status' => StatusReserva::EmEspera->value,
        ]);

        $this->service->devolverExemplar($emprestimo);

        $this->assertSame(StatusExemplar::Reservado->value, $exemplar->fresh()->status);
        $this->assertSame(StatusReserva::Notificada->value, $reserva->fresh()->status);
        $this->assertSame($exemplar->id, $reserva->fresh()->exemplar_id);
    }
}

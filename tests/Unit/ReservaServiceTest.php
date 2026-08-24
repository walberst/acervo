<?php declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\StatusExemplar;
use App\Enums\StatusReserva;
use App\Exceptions\Dominio\ReservaDesnecessariaException;
use App\Exceptions\Dominio\ReservaDuplicadaException;
use App\Exceptions\Dominio\ReservaNaoCancelavelException;
use App\Models\Exemplar;
use App\Models\Livro;
use App\Models\Reserva;
use App\Models\Usuario;
use App\Services\ReservaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaServiceTest extends TestCase
{
    use RefreshDatabase;

    private ReservaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ReservaService::class);
    }

    public function test_reserva_livro_sem_exemplar_disponivel(): void
    {
        $livro = Livro::factory()->create();
        Exemplar::factory()->create(['livro_id' => $livro->id, 'status' => StatusExemplar::Emprestado->value]);
        $usuario = Usuario::factory()->create();

        $reserva = $this->service->reservar($usuario, $livro);

        $this->assertSame(StatusReserva::EmEspera->value, $reserva->status);
        $this->assertSame($usuario->id, $reserva->usuario_id);
    }

    public function test_nao_permite_reservar_livro_com_exemplar_disponivel(): void
    {
        $livro = Livro::factory()->create();
        Exemplar::factory()->create(['livro_id' => $livro->id, 'status' => StatusExemplar::Disponivel->value]);
        $usuario = Usuario::factory()->create();

        $this->expectException(ReservaDesnecessariaException::class);

        $this->service->reservar($usuario, $livro);
    }

    public function test_nao_permite_reserva_duplicada_do_mesmo_usuario(): void
    {
        $livro = Livro::factory()->create();
        Exemplar::factory()->create(['livro_id' => $livro->id, 'status' => StatusExemplar::Emprestado->value]);
        $usuario = Usuario::factory()->create();

        $this->service->reservar($usuario, $livro);

        $this->expectException(ReservaDuplicadaException::class);

        $this->service->reservar($usuario, $livro);
    }

    public function test_cancelar_reserva_notificada_repassa_exemplar_ao_proximo(): void
    {
        $livro = Livro::factory()->create();
        $exemplar = Exemplar::factory()->create(['livro_id' => $livro->id, 'status' => StatusExemplar::Reservado->value]);

        $primeiraReserva = Reserva::factory()->create([
            'livro_id' => $livro->id,
            'exemplar_id' => $exemplar->id,
            'status' => StatusReserva::Notificada->value,
        ]);

        $segundaReserva = Reserva::factory()->create([
            'livro_id' => $livro->id,
            'status' => StatusReserva::EmEspera->value,
        ]);

        $this->service->cancelar($primeiraReserva);

        $this->assertSame(StatusReserva::Cancelada->value, $primeiraReserva->fresh()->status);
        $this->assertSame(StatusReserva::Notificada->value, $segundaReserva->fresh()->status);
        $this->assertSame($exemplar->id, $segundaReserva->fresh()->exemplar_id);
    }

    public function test_cancelar_reserva_notificada_sem_fila_libera_exemplar(): void
    {
        $livro = Livro::factory()->create();
        $exemplar = Exemplar::factory()->create(['livro_id' => $livro->id, 'status' => StatusExemplar::Reservado->value]);

        $reserva = Reserva::factory()->create([
            'livro_id' => $livro->id,
            'exemplar_id' => $exemplar->id,
            'status' => StatusReserva::Notificada->value,
        ]);

        $this->service->cancelar($reserva);

        $this->assertSame(StatusExemplar::Disponivel->value, $exemplar->fresh()->status);
    }

    public function test_nao_permite_cancelar_reserva_ja_atendida(): void
    {
        $reserva = Reserva::factory()->create(['status' => StatusReserva::Atendida->value]);

        $this->expectException(ReservaNaoCancelavelException::class);

        $this->service->cancelar($reserva);
    }
}

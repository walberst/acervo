<?php declare(strict_types=1);

namespace Database\Factories;

use App\Enums\StatusReserva;
use App\Models\Livro;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Reserva> */
class ReservaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'usuario_id' => Usuario::factory(),
            'livro_id' => Livro::factory(),
            'status' => StatusReserva::EmEspera->value,
        ];
    }
}

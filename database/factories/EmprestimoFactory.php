<?php declare(strict_types=1);

namespace Database\Factories;

use App\Models\Exemplar;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/** @extends Factory<\App\Models\Emprestimo> */
class EmprestimoFactory extends Factory
{
    public function definition(): array
    {
        $retirada = Carbon::instance($this->faker->dateTimeBetween('-30 days', '-1 days'));

        return [
            'usuario_id' => Usuario::factory(),
            'exemplar_id' => Exemplar::factory(),
            'data_retirada' => $retirada,
            'data_prevista_devolucao' => $retirada->copy()->addDays(14),
            'data_devolucao' => null,
            'valor_multa' => null,
        ];
    }

    public function atrasado(): static
    {
        return $this->state(fn (): array => [
            'data_retirada' => Carbon::now()->subDays(20),
            'data_prevista_devolucao' => Carbon::now()->subDays(6),
        ]);
    }

    public function devolvido(): static
    {
        return $this->state(fn (array $attributes): array => [
            'data_devolucao' => Carbon::parse($attributes['data_prevista_devolucao'])->addDay(),
            'valor_multa' => 0,
        ]);
    }
}

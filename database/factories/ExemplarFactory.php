<?php declare(strict_types=1);

namespace Database\Factories;

use App\Enums\StatusExemplar;
use App\Models\Livro;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Exemplar> */
class ExemplarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'livro_id' => Livro::factory(),
            'codigo_patrimonial' => strtoupper($this->faker->unique()->bothify('EX-####??')),
            'status' => StatusExemplar::Disponivel->value,
        ];
    }

    public function emprestado(): static
    {
        return $this->state(fn (): array => ['status' => StatusExemplar::Emprestado->value]);
    }

    public function reservado(): static
    {
        return $this->state(fn (): array => ['status' => StatusExemplar::Reservado->value]);
    }
}

<?php declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Livro> */
class LivroFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titulo' => ucfirst($this->faker->words(3, true)),
            'autor' => $this->faker->name(),
            'isbn' => $this->faker->unique()->numerify('978-#-####-####-#'),
        ];
    }
}

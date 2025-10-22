<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alumno>
 */
class AlumnoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       $sexo = $this->faker->randomElement(['M', 'F', 'Otro']);
        return [
        'codigo' => $this->faker->unique()->numerify('ALU######'),
        'nombre' => $this->faker->name($sexo === 'M' ? 'male' : 'female'),
        'correo' => $this->faker->unique()->safeEmail(),
        'fecha_nacimiento' => $this->faker->date('Y-m-d', '2005-01-01'),
        'sexo' => $sexo,
        'carrera' => $this->faker->randomElement(['Ingeniería de Software', 'Contabilidad', 'Administración']),
        ];
    }
}

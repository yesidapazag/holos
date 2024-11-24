<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'denominacion' => $this->faker->randomElement(['Computadora de Escritorio', 
                'Impresora', 
                'Monitor', 
                'Electrocardiógrafo', 
                'Ventilador Mecánico'
            ]),
            'marca' => $this->faker->randomElement(['Dell', 'HP', 'Samsung', 'GE', 'Philips']),
            'modelo' => strtoupper($this->faker->bothify('###??')),
            'serie' => strtoupper($this->faker->bothify('?????-#####')),
            'codPatrimonial' => strtoupper($this->faker->bothify('CPE-#####')),
            'idAmbiente' => $this->faker->numberBetween(1, 20), // Relación con Ambiente
            'idServicio' => $this->faker->randomElement([7, 8,9,10,28,29,30]), // Relación con Servicio
            'idTipoEquipo' => $this->faker->numberBetween(1, 5), // Relación con TipoEquipo
            'idPiso' => $this->faker->numberBetween(1, 3), // Relación con TipoEquipo
            'idSector' => $this->faker->numberBetween(1, 5), // Relación con TipoEquipo
        ];
    }
}

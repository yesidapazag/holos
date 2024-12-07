<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => $this->faker->unique()->numberBetween(100000, 999999),
            'descripcion' => $this->faker->randomElement([
                // Herramientas
                'Destornillador',
                'Martillo',
                'Alicate',
                'Llave inglesa',
                'Sierra circular',
                'Taladro eléctrico',
                'Cinta métrica',
                'Nivel láser',
                'Pistola de calor',
            
                // Materiales
                'Madera',
                'Acero inoxidable',
                'Aluminio',
                'Hormigón',
                'Vidrio templado',
                'PVC',
                'Cobre',
                'Plástico',
                'Fibra de carbono',
            
                // Insumos
                'Aceite lubricante',
                'Papel de lija',
                'Cinta adhesiva',
                'Disco de corte',
                'Tornillos',
                'Clavos',
                'Pintura',
                'Silicona',
                'Masilla',
                'Pegamento',
            ]),
            'marca' => $this->faker->randomElement(['Dell', 'HP', 'Samsung', 'GE', 'Philips', 'Trupper', 'Asus']),
            'idUnidadMedida' => $this->faker->numberBetween(1, 7),  // Selecciona un id al azar de la tabla 'unidad_medida'
            'idTipoProducto' => $this->faker->numberBetween(1, 4),  // Selecciona un id al azar de la tabla 'tipo_producto'
            'precio' => $this->faker->randomFloat(2, 1, 1000),  // Precio aleatorio entre 1 y 1000 con 2 decimales
            //'marca' => $this->faker->word(),  // Valor ficticio para 'marca'
        ];
    }
}

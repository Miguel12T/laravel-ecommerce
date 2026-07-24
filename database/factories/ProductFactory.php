<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
      // Precios base para calculos realistas
        $precio_compra   = $this->faker->randomFloat(2, 10, 500);
        $margen_ganancia = $this->faker->randomElement([0.15, 0.20, 0.25, 0.30, 0.35, 0.40]); // Margen de ganancia entre 15% y 40%
        $precio_venta    = $precio_compra * (1 + $margen_ganancia);
      // Generar codigo unico
        $codigo_unico = strtoupper($this->faker->bothify('PROD-####'));
        // $codigo_unico = 'PROD' . $this->faker->unique()->numberBetween(1000, 9999);

        // Nombre de productos realistas por cartegoria
        $elctronica      = ['Smartphone', 'Laptop', 'Tablet', 'Smartwatch', 'Auriculares', 'Cámara', 'Televisor', 'Altavoz Bluetooth'];
        $ropa            = ['Camiseta', 'Pantalones', 'Chaqueta', 'Vestido', 'Falda', 'Sudadera', 'Zapatos Deportivos', 'Botas'];
        $hogar           = ['Sofá', 'Mesa de Comedor', 'Silla', 'Cama', 'Lámpara', 'Estantería', 'Alfombra', 'Cortinas'];
        $juguetes        = ['Muñeca', 'Coche de Juguete', 'Rompecabezas', 'Juego de Construcción', 'Pelota', 'Avión de Juguete', 'Set de Ciencia', 'Figuras de Acción'];
        $deportes        = ['Balón de Fútbol', 'Raqueta de Tenis', 'Bicicleta', 'Patines', 'Tabla de Surf', 'Pesas', 'Cuerda para Saltar', 'Casco de Ciclismo'];
        $categorias      = array_merge($elctronica, $ropa, $hogar, $juguetes, $deportes);
        $nombre          = $this->faker->unique()->randomElement($categorias);
        $edicion         = $this->faker->randomElement(['Básico', 'Avanzado', 'Pro', 'Plus', 'Edition', '2024', 'XL', 'Mini']);
        $nombre_completo = "{$nombre} {$edicion}";
        return [
            'category_id'      => Categoria::inRandomOrder()->first()->id ?? Categoria::factory()->create()->id,
            'nombre'            => $nombre_completo,
            'codigo'            => $codigo_unico,
            'descripcion_corta' => $this->faker->sentence(8),
            'descripcion_larga' => $this->faker->paragraphs(3, true),
            'precio_compra'     => $precio_compra,
            'precio_venta'      => round($precio_venta, 2),
            'stock'             => $this->faker->numberBetween(0, 100),
        ];
    }
}

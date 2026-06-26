<?php

namespace Database\Factories\Tenants;

use App\Models\Tenants\Category;
use App\Models\Tenants\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tenants\Product>
 */
class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     */
    public function definition()
    {
        $frenchProducts = [
            'Ordinateur Portable', 'Smartphone 5G', 'Casque Sans Fil', 'Télévision 4K',
            'T-shirt en Coton', 'Pantalon en Jean', 'Chaussures de Sport',
            'Lait Entier', 'Pain de Campagne', 'Jus d\'Orange', 'Café en Grains',
            'Parfum Élégant', 'Crème Hydratante', 'Shampoing Doux',
            'Micro-ondes', 'Réfrigérateur', 'Aspirateur Robot'
        ];

        return [
            'category_id' => Category::all()->random(),
            'name' => $this->faker->randomElement($frenchProducts) . ' ' . $this->faker->word(),
            'initial_price' => rand(50, 600) * 100,
            'selling_price' => rand(650, 1000) * 100,
            'unit' => 'PCS',
            'type' => 'product',
        ];
    }
}

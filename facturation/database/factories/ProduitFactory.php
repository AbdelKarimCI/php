<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition(): array
    {
        return [
            'reference' => Str::upper($this->faker->unique()->bothify('PR-###')),
            'designation' => $this->faker->words(3, true),
            'prix_unitaire' => $this->faker->randomFloat(2, 10, 999),
        ];
    }
}

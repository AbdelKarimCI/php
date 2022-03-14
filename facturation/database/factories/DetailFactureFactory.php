<?php

namespace Database\Factories;

use App\Models\DetailFacture;
use App\Models\Facture;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetailFacture>
 */
class DetailFactureFactory extends Factory
{
    protected $model = DetailFacture::class;

    public function definition(): array
    {
        $produit = Produit::factory()->create();
        $quantite = $this->faker->numberBetween(1, 10);
        $prix = $this->faker->randomFloat(2, 10, 500);

        return [
            'facture_id' => Facture::factory(),
            'produit_id' => $produit->id,
            'produit_reference' => $produit->reference,
            'designation' => $produit->designation,
            'prix_unitaire' => $prix,
            'quantite' => $quantite,
            'total_ligne' => round($prix * $quantite, 2),
        ];
    }
}

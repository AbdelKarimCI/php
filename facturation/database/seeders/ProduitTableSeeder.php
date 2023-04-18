<?php

namespace Database\Seeders;

use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Produit::truncate();

        $produits = [
            ['reference' => 'PRD001', 'designation' => 'Abonnement SaaS', 'prix_unitaire' => 1200],
            ['reference' => 'PRD002', 'designation' => 'TMA annuelle', 'prix_unitaire' => 860],
            ['reference' => 'PRD003', 'designation' => 'Formation utilisateurs', 'prix_unitaire' => 450],
            ['reference' => 'PRD004', 'designation' => 'Audit de performance', 'prix_unitaire' => 650],
            ['reference' => 'PRD005', 'designation' => 'Pack onboarding', 'prix_unitaire' => 300],
        ];

        foreach ($produits as $produit) {
            Produit::create($produit);
        }
    }
}

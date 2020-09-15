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

        Produit::create([
            'reference' => 'PRD001',
            'designation' => 'Abonnement SaaS',
            'prix_unitaire' => 1200,
        ]);

        Produit::create([
            'reference' => 'PRD002',
            'designation' => 'TMA annuelle',
            'prix_unitaire' => 860,
        ]);

        Produit::create([
            'reference' => 'PRD003',
            'designation' => 'Formation utilisateurs',
            'prix_unitaire' => 450,
        ]);
    }
}

<?php

use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitTableSeeder extends Seeder
{
    public function run()
    {
        Produit::truncate();

        Produit::create([
            'reference' => 'PR001',
            'designation' => 'Licence Logicielle',
            'prix_unitaire' => 199.90,
        ]);

        Produit::create([
            'reference' => 'PR002',
            'designation' => 'Support Annuel',
            'prix_unitaire' => 499.00,
        ]);

        Produit::create([
            'reference' => 'PR003',
            'designation' => 'Formation Utilisateur',
            'prix_unitaire' => 899.00,
        ]);
    }
}

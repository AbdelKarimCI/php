<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        Client::truncate();

        $clients = [
            ['identifiant' => 'CL001', 'nom' => 'Société Alpha', 'email' => 'contact@societe-alpha.test'],
            ['identifiant' => 'CL002', 'nom' => 'Entreprise Beta', 'email' => 'info@entreprise-beta.test'],
            ['identifiant' => 'CL003', 'nom' => 'Client Gamma', 'email' => 'gamma@example.test'],
            ['identifiant' => 'CL004', 'nom' => 'Collectivité Delta', 'email' => 'delta@collectivite.test'],
            ['identifiant' => 'CL005', 'nom' => 'Agence Epsilon', 'email' => 'contact@agence-epsilon.test'],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}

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

        Client::create([
            'identifiant' => 'CL001',
            'nom' => 'Societe Alpha',
            'email' => 'contact@societe-alpha.test',
        ]);

        Client::create([
            'identifiant' => 'CL002',
            'nom' => 'Entreprise Beta',
            'email' => 'info@entreprise-beta.test',
        ]);

        Client::create([
            'identifiant' => 'CL003',
            'nom' => 'Client Gamma',
            'email' => 'gamma@example.test',
        ]);
    }
}

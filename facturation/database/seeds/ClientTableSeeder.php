<?php

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientTableSeeder extends Seeder
{
    public function run()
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

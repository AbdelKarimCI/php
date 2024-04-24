<?php

namespace Tests\Feature;

use App\Enums\FactureStatus;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Tests\TestCase;

class BillingCrudCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_console_command_creates_client(): void
    {
        $exitCode = Artisan::call('billing:crud', [
            'entity' => 'clients',
            'action' => 'create',
            '--data' => json_encode([
                'identifiant' => 'CL-CONSOLE',
                'nom' => 'Client Console',
                'email' => 'console@example.test',
            ], JSON_THROW_ON_ERROR),
        ]);

        $this->assertSame(SymfonyCommand::SUCCESS, $exitCode);

        $this->assertDatabaseHas('clients', [
            'identifiant' => 'CL-CONSOLE',
            'email' => 'console@example.test',
        ]);
    }

    public function test_console_command_creates_facture_with_details(): void
    {
        $client = Client::factory()->create();
        $produit = Produit::factory()->create(['prix_unitaire' => 42.0]);

        $exitCode = Artisan::call('billing:crud', [
            'entity' => 'factures',
            'action' => 'create',
            '--data' => json_encode([
                'numero' => 'FA-CONSOLE-001',
                'client_id' => $client->id,
                'date_emission' => now()->toDateString(),
                'etat' => FactureStatus::Draft->value,
                'details' => [
                    [
                        'produit_reference' => $produit->reference,
                        'designation' => $produit->designation,
                        'prix_unitaire' => 42.0,
                        'quantite' => 2,
                    ],
                ],
            ], JSON_THROW_ON_ERROR),
        ]);

        $this->assertSame(SymfonyCommand::SUCCESS, $exitCode);

        $this->assertDatabaseHas('factures', [
            'numero' => 'FA-CONSOLE-001',
            'client_id' => $client->id,
        ]);

        $this->assertDatabaseHas('detail_factures', [
            'produit_reference' => $produit->reference,
            'quantite' => 2,
        ]);
    }
}

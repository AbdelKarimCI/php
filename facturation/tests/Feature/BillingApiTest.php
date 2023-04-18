<?php

namespace Tests\Feature;

use App\Enums\FactureStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BillingApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected string $apiPassword = 'secret-api-pass';

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'api@example.test',
            'password' => bcrypt($this->apiPassword),
        ]);
    }

    public function test_full_crud_flow_across_clients_products_factures_and_details(): void
    {
        $headers = $this->authHeaders();

        // --- Client CRUD
        $clientResponse = $this->withHeaders($headers)->postJson('/api/clients', [
            'identifiant' => 'CL900',
            'nom' => 'Client Test',
            'email' => 'client@example.test',
        ]);

        $clientResponse->assertCreated()->assertJsonPath('data.identifiant', 'CL900');
        $clientId = $clientResponse->json('data.id');

        $this->withHeaders($headers)->putJson('/api/clients/CL900', [
            'nom' => 'Client Test Modifie',
            'email' => 'client-modifie@example.test',
        ])->assertOk()->assertJsonPath('data.nom', 'Client Test Modifie');

        // --- Product CRUD
        $productResponse = $this->withHeaders($headers)->postJson('/api/produits', [
            'reference' => 'PR900',
            'designation' => 'Produit Test',
            'prix_unitaire' => 99.5,
        ]);

        $productResponse->assertCreated()->assertJsonPath('data.reference', 'PR900');

        $this->withHeaders($headers)->putJson('/api/produits/PR900', [
            'designation' => 'Produit Test Modifie',
            'prix_unitaire' => 129.9,
        ])->assertOk()->assertJsonPath('data.designation', 'Produit Test Modifie');

        // Second product for detail scenarios
        $this->withHeaders($headers)->postJson('/api/produits', [
            'reference' => 'PR901',
            'designation' => 'Produit Secondaire',
            'prix_unitaire' => 59.9,
        ])->assertCreated();

        // --- Facture creation
        $numero = 'FA-' . Str::upper(Str::random(6));
        $createFacture = $this->withHeaders($headers)->postJson('/api/factures', [
            'numero' => $numero,
            'client_id' => $clientId,
            'date_emission' => now()->toDateString(),
            'etat' => FactureStatus::Draft->value,
            'details' => [
                [
                    'produit_reference' => 'PR900',
                    'designation' => 'Produit Test Modifie',
                    'prix_unitaire' => 129.9,
                    'quantite' => 2,
                ],
            ],
        ]);

        $createFacture->assertCreated()->assertJsonPath('data.numero', $numero);
        $factureId = $createFacture->json('data.id');

        $this->assertDatabaseHas('factures', [
            'numero' => $numero,
            'client_id' => $clientId,
            'etat' => FactureStatus::Draft->value,
        ]);

        // --- Facture update (including detail quantities)
        $updateFacture = $this->withHeaders($headers)->putJson("/api/factures/{$numero}", [
            'client_id' => $clientId,
            'date_emission' => now()->toDateString(),
            'etat' => FactureStatus::Sent->value,
            'details' => [
                [
                    'produit_reference' => 'PR900',
                    'designation' => 'Produit Test Modifie',
                    'prix_unitaire' => 129.9,
                    'quantite' => 3,
                ],
            ],
        ]);

        $updateFacture->assertOk()->assertJsonPath('data.etat', FactureStatus::Sent->value);

        // --- Add a new detail line
        $this->withHeaders($headers)->postJson("/api/factures/{$numero}/details", [
            'produit_reference' => 'PR901',
            'designation' => 'Produit Secondaire',
            'prix_unitaire' => 59.9,
            'quantite' => 1,
        ])->assertCreated();

        // Fetch details to identify the route key
        $details = $this->withHeaders($headers)->getJson("/api/factures/{$numero}/details")
            ->assertOk()
            ->json('data');

        $detailKey = collect($details)->firstWhere('produit_reference', 'PR901')['produit_reference'] ?? null;
        $this->assertNotNull($detailKey);

        // --- Update the secondary detail
        $this->withHeaders($headers)->putJson("/api/factures/{$numero}/details/{$detailKey}", [
            'produit_reference' => 'PR901',
            'designation' => 'Produit Secondaire',
            'prix_unitaire' => 69.9,
            'quantite' => 2,
        ])->assertOk()->assertJsonPath('data.quantite', 2);

        // --- Delete the secondary detail
        $this->withHeaders($headers)->deleteJson("/api/factures/{$numero}/details/{$detailKey}")
            ->assertNoContent();

        $this->assertDatabaseMissing('detail_factures', [
            'facture_id' => $factureId,
            'produit_reference' => 'PR901',
        ]);

        // --- Finalise facture (mark as paid) then delete
        $this->withHeaders($headers)->putJson("/api/factures/{$numero}", [
            'client_id' => $clientId,
            'date_emission' => now()->toDateString(),
            'etat' => FactureStatus::Paid->value,
            'date_paiement' => now()->toDateString(),
            'details' => [
                [
                    'produit_reference' => 'PR900',
                    'designation' => 'Produit Test Modifie',
                    'prix_unitaire' => 129.9,
                    'quantite' => 1,
                ],
            ],
        ])->assertOk()->assertJsonPath('data.etat', FactureStatus::Paid->value);

        $this->withHeaders($headers)->deleteJson("/api/factures/{$numero}")
            ->assertNoContent();

        $this->assertDatabaseMissing('factures', ['numero' => $numero]);

        // --- Delete product and client now that facture is gone
        $this->withHeaders($headers)->deleteJson('/api/produits/PR900')->assertNoContent();
        $this->withHeaders($headers)->deleteJson('/api/produits/PR901')->assertNoContent();
        $this->withHeaders($headers)->deleteJson('/api/clients/CL900')->assertNoContent();

        $this->assertDatabaseMissing('clients', ['identifiant' => 'CL900']);
        $this->assertDatabaseMissing('produits', ['reference' => 'PR900']);
        $this->assertDatabaseMissing('produits', ['reference' => 'PR901']);
    }

    protected function authHeaders(): array
    {
        return [
            'Authorization' => 'Basic ' . base64_encode($this->user->email . ':' . $this->apiPassword),
            'Accept' => 'application/json',
        ];
    }
}


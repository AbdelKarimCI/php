<?php

namespace Tests\Unit;

use App\Enums\FactureStatus;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use App\Services\Billing\FactureService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactureServiceTest extends TestCase
{
    use RefreshDatabase;

    protected FactureService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(FactureService::class);
    }

    public function test_create_facture_with_details_recalculates_total(): void
    {
        $client = Client::factory()->create();
        $produit = Produit::factory()->create(['prix_unitaire' => 19.5]);

        $facture = $this->service->create([
            'numero' => 'FA-UNIT-001',
            'client_id' => $client->id,
            'date_emission' => now()->toDateString(),
            'etat' => FactureStatus::Draft->value,
            'details' => [
                [
                    'produit_reference' => $produit->reference,
                    'designation' => $produit->designation,
                    'prix_unitaire' => 19.5,
                    'quantite' => 2,
                ],
            ],
        ]);

        $this->assertInstanceOf(Facture::class, $facture);
        $this->assertSame('FA-UNIT-001', $facture->numero);
        $this->assertEquals(39.0, (float) $facture->total_ht);
        $this->assertCount(1, $facture->details);
    }

    public function test_update_facture_syncs_details_and_marks_as_paid(): void
    {
        $client = Client::factory()->create();
        $produitA = Produit::factory()->create(['prix_unitaire' => 12.5]);
        $produitB = Produit::factory()->create(['prix_unitaire' => 7.5]);

        $facture = $this->service->create([
            'numero' => 'FA-UNIT-002',
            'client_id' => $client->id,
            'date_emission' => now()->toDateString(),
            'etat' => FactureStatus::Draft->value,
            'details' => [
                [
                    'produit_reference' => $produitA->reference,
                    'designation' => $produitA->designation,
                    'prix_unitaire' => 12.5,
                    'quantite' => 1,
                ],
            ],
        ]);

        $updated = $this->service->update($facture, [
            'numero' => $facture->numero,
            'client_id' => $client->id,
            'date_emission' => now()->toDateString(),
            'etat' => FactureStatus::Paid->value,
            'details' => [
                [
                    'produit_reference' => $produitB->reference,
                    'designation' => $produitB->designation,
                    'prix_unitaire' => 7.5,
                    'quantite' => 3,
                ],
            ],
        ]);

        $this->assertEquals(FactureStatus::Paid->value, $updated->etat->value);
        $this->assertCount(1, $updated->details);
        $this->assertEquals(22.5, (float) $updated->total_ht);
        $this->assertNotNull($updated->date_paiement);
    }
}

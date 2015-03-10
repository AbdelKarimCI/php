<?php

use App\Models\Client;
use App\Models\DetailFacture;
use App.Models\Facture;
use App\Models\Produit;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FactureTableSeeder extends Seeder
{
    public function run()
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        DetailFacture::truncate();
        Facture::truncate();

        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        $facture1 = $this->createFacture('FA-2014-001', '2014-01-10', 'CL001', [
            ['reference' => 'PR001', 'quantite' => 2, 'prix' => 199.90],
            ['reference' => 'PR002', 'quantite' => 1, 'prix' => 499.00],
        ]);

        $facture2 = $this->createFacture('FA-2014-002', '2014-02-05', 'CL002', [
            ['reference' => 'PR001', 'quantite' => 5, 'prix' => 189.90],
            ['reference' => 'PR003', 'quantite' => 2, 'prix' => 899.00],
        ]);

        $facture1->recalculateTotal();
        $facture2->recalculateTotal();
    }

    protected function createFacture($numero, $dateEmission, $clientIdentifiant, array $details)
    {
        $client = Client::where('identifiant', $clientIdentifiant)->firstOrFail();

        $facture = new Facture();
        $facture->numero = $numero;
        $facture->date_emission = Carbon::parse($dateEmission);
        $facture->total_ht = 0;
        $facture->client()->associate($client);
        $facture->save();

        foreach ($details as $item) {
            $produit = Produit::where('reference', $item['reference'])->firstOrFail();

            $detail = new DetailFacture([
                'produit_reference' => $produit->reference,
                'designation' => $produit->designation,
                'prix_unitaire' => $item['prix'],
                'quantite' => $item['quantite'],
                'total_ligne' => $item['prix'] * $item['quantite'],
            ]);

            $detail->facture()->associate($facture);
            $detail->produit()->associate($produit);
            $detail->save();
        }

        return $facture;
    }
}

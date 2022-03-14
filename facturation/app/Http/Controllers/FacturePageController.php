<?php

namespace App\Http\Controllers;

use App\Models\Facture;

class FacturePageController extends Controller
{
    public function index()
    {
        $factures = Facture::with('client')
            ->orderBy('date_emission', 'desc')
            ->orderBy('numero')
            ->get()
            ->map(function (Facture $facture) {
                $client = $facture->client;

                return [
                    'numero' => $facture->numero,
                    'date_emission' => $facture->date_emission
                        ? $facture->date_emission->format('Y-m-d')
                        : '',
                    'client' => $client
                        ? sprintf('%s (%s)', $client->nom, $client->identifiant)
                        : '',
                    'total_ht' => $facture->total_ht,
                ];
            });

        return view('front.factures.index', ['factures' => $factures]);
    }
}



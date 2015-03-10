<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Produit;
use App\Models\Facture;
use App\Models\DetailFacture;
use Carbon\Carbon;

class DtoMapper
{
    public static function normalizePayload(array $payload)
    {
        $normalized = [];

        foreach ($payload as $key => $value) {
            $normalizedKey = is_string($key)
                ? self::normalizeKey($key)
                : $key;

            $normalized[$normalizedKey] = is_array($value)
                ? self::normalizePayload($value)
                : $value;
        }

        return $normalized;
    }

    protected static function normalizeKey($key)
    {
        $withUnderscores = preg_replace('/([a-z0-9])([A-Z])/', '$1_$2', $key);
        $withUnderscores = str_replace(['-', ' '], '_', $withUnderscores);

        return strtolower($withUnderscores);
    }

    public static function clientFromPayload(array $payload)
    {
        $data = self::normalizePayload($payload);

        return [
            'identifiant' => self::stringValue($data, 'identifiant'),
            'nom' => self::stringValue($data, 'nom'),
            'email' => self::stringValue($data, 'email'),
        ];
    }

    public static function produitFromPayload(array $payload)
    {
        $data = self::normalizePayload($payload);

        return [
            'reference' => self::stringValue($data, 'reference'),
            'designation' => self::stringValue($data, 'designation'),
            'prix_unitaire' => self::numericValue($data, 'prix_unitaire'),
        ];
    }

    public static function detailFromPayload(array $payload)
    {
        $data = self::normalizePayload($payload);

        return [
            'produit' => isset($data['produit']) && is_array($data['produit'])
                ? self::produitFromPayload($data['produit'])
                : null,
            'quantite' => self::intValue($data, 'quantite'),
            'prix_unitaire' => self::numericValue($data, 'prix_unitaire'),
        ];
    }

    public static function factureFromPayload(array $payload)
    {
        $data = self::normalizePayload($payload);

        $details = [];
        if (isset($data['details']) && is_array($data['details'])) {
            foreach ($data['details'] as $detail) {
                if (!is_array($detail)) {
                    continue;
                }

                $details[] = self::detailFromPayload($detail);
            }
        }

        return [
            'numero' => self::stringValue($data, 'numero'),
            'date_emission' => self::dateValue($data, 'date_emission'),
            'client' => isset($data['client']) && is_array($data['client'])
                ? self::clientFromPayload($data['client'])
                : null,
            'details' => $details,
        ];
    }

    public static function clientToDto(Client $client)
    {
        return [
            'Identifiant' => $client->identifiant,
            'Nom' => $client->nom,
            'Email' => $client->email,
        ];
    }

    public static function produitToDto(Produit $produit)
    {
        return [
            'Reference' => $produit->reference,
            'Designation' => $produit->designation,
            'PrixUnitaire' => (float) $produit->prix_unitaire,
        ];
    }

    public static function detailToDto(DetailFacture $detail)
    {
        return [
            'Produit' => [
                'Reference' => $detail->produit_reference,
                'Designation' => $detail->designation,
                'PrixUnitaire' => (float) $detail->prix_unitaire,
            ],
            'Quantite' => (int) $detail->quantite,
            'PrixUnitaire' => (float) $detail->prix_unitaire,
            'TotalLigne' => (float) $detail->total_ligne,
        ];
    }

    public static function factureToDto(Facture $facture)
    {
        $facture->load(['client', 'details']);

        return [
            'Numero' => $facture->numero,
            'DateEmission' => $facture->date_emission
                ? $facture->date_emission->toIso8601String()
                : null,
            'Client' => $facture->client
                ? self::clientToDto($facture->client)
                : null,
            'Details' => $facture->details
                ->map(function (DetailFacture $detail) {
                    return self::detailToDto($detail);
                })
                ->values()
                ->all(),
            'TotalHT' => (float) $facture->total_ht,
        ];
    }

    protected static function stringValue(array $data, $key)
    {
        if (!array_key_exists($key, $data) || $data[$key] === null) {
            return null;
        }

        return trim((string) $data[$key]);
    }

    protected static function numericValue(array $data, $key)
    {
        if (!array_key_exists($key, $data) || $data[$key] === null || $data[$key] === '') {
            return null;
        }

        return (float) $data[$key];
    }

    protected static function intValue(array $data, $key)
    {
        $value = self::numericValue($data, $key);

        return $value === null ? null : (int) round($value);
    }

    protected static function dateValue(array $data, $key)
    {
        if (!array_key_exists($key, $data) || empty($data[$key])) {
            return null;
        }

        if ($data[$key] instanceof Carbon) {
            return $data[$key];
        }

        return Carbon::parse($data[$key]);
    }
}

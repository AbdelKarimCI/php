<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\DetailFacture;
use App\Models\Facture;
use App\Models\Produit;
use App\Services\DtoMapper;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with(['client', 'details'])
            ->orderBy('date_emission', 'desc')
            ->orderBy('numero')
            ->get();

        $payload = $factures->map(function (Facture $facture) {
            return DtoMapper::factureToDto($facture);
        })->values();

        return response()->json($payload, 200);
    }

    public function show($numero)
    {
        if (empty($numero)) {
            return $this->badRequest("Numero requis.");
        }

        $facture = $this->findByNumero($numero);
        if (!$facture) {
            return $this->notFound("Facture introuvable.");
        }

        return response()->json(DtoMapper::factureToDto($facture), 200);
    }

    public function store(Request $request)
    {
        $raw = $this->payload($request);
        $normalized = DtoMapper::normalizePayload($raw);

        $validator = Validator::make($normalized, $this->validationRules());
        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        try {
            $data = DtoMapper::factureFromPayload($raw);
        } catch (Exception $ex) {
            return $this->badRequest($ex->getMessage());
        }

        if (Facture::where('numero', $data['numero'])->exists()) {
            return $this->badRequest("Numero de facture deja utilise.");
        }

        $facture = DB::transaction(function () use ($data) {
            $client = $this->ensureClient($data['client']);

            $facture = new Facture();
            $facture->numero = $data['numero'];
            $facture->date_emission = $data['date_emission'] instanceof Carbon
                ? $data['date_emission']
                : Carbon::parse($data['date_emission']);
            $facture->total_ht = 0;
            $facture->client()->associate($client);
            $facture->save();

            $this->syncDetails($facture, $data['details']);

            $facture->recalculateTotal();
            return $facture->fresh(['client', 'details']);
        });

        return response()
            ->json(DtoMapper::factureToDto($facture), 201)
            ->header('Location', url('api/factures/' . $facture->numero));
    }

    public function update(Request $request, $numero)
    {
        $facture = $this->findByNumero($numero);
        if (!$facture) {
            return $this->notFound("Facture introuvable.");
        }

        $raw = $this->payload($request);
        $normalized = DtoMapper::normalizePayload($raw);

        if (!empty($normalized['numero']) && !empty($numero) && strcasecmp($normalized['numero'], $numero) !== 0) {
            return $this->badRequest("Le numero de l'URL ne correspond pas au corps de la requete.");
        }

        $normalized['numero'] = empty($numero)
            ? (isset($normalized['numero']) ? $normalized['numero'] : null)
            : $numero;

        if (empty($normalized['numero'])) {
            return $this->badRequest("Numero requis.");
        }

        $rules = $this->validationRules($facture->id);
        $validator = Validator::make($normalized, $rules);
        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        try {
            $data = DtoMapper::factureFromPayload($raw);
            $data['numero'] = $normalized['numero'];
        } catch (Exception $ex) {
            return $this->badRequest($ex->getMessage());
        }

        $facture = DB::transaction(function () use ($facture, $data) {
            $client = $this->ensureClient($data['client']);

            $facture->numero = $data['numero'];
            $facture->date_emission = $data['date_emission'] instanceof Carbon
                ? $data['date_emission']
                : Carbon::parse($data['date_emission']);
            $facture->client()->associate($client);
            $facture->save();

            $facture->details()->delete();
            $this->syncDetails($facture, $data['details']);

            $facture->recalculateTotal();
            return $facture->fresh(['client', 'details']);
        });

        return response()->json(DtoMapper::factureToDto($facture), 200);
    }

    public function destroy($numero)
    {
        if (empty($numero)) {
            return $this->badRequest("Numero requis.");
        }

        $facture = $this->findByNumero($numero);
        if ($facture) {
            $facture->delete();
        }

        return response()->json(null, 204);
    }

    protected function payload(Request $request)
    {
        $content = $request->json()->all();

        if (empty($content)) {
            $content = $request->all();
        }

        return $content;
    }

    protected function findByNumero($numero)
    {
        return Facture::with(['client', 'details'])
            ->where('numero', $numero)
            ->first();
    }

    protected function ensureClient(array $data)
    {
        $client = Client::firstOrNew(['identifiant' => $data['identifiant']]);
        $client->nom = $data['nom'];
        $client->email = $data['email'];
        $client->save();

        return $client;
    }

    protected function ensureProduit(array $data)
    {
        $produit = Produit::firstOrNew(['reference' => $data['reference']]);
        $produit->designation = $data['designation'];
        $produit->prix_unitaire = $data['prix_unitaire'];
        $produit->save();

        return $produit;
    }

    protected function syncDetails(Facture $facture, array $details)
    {
        foreach ($details as $line) {
            if (empty($line['produit'])) {
                throw new Exception("Detail requis: produit manquant.");
            }

            $produit = $this->ensureProduit($line['produit']);
            $prixUnitaire = $line['prix_unitaire'] !== null
                ? $line['prix_unitaire']
                : $produit->prix_unitaire;

            $detail = new DetailFacture([
                'produit_reference' => $produit->reference,
                'designation' => $line['produit']['designation'],
                'prix_unitaire' => $prixUnitaire,
                'quantite' => $line['quantite'],
                'total_ligne' => $prixUnitaire * $line['quantite'],
            ]);

            $detail->facture()->associate($facture);
            $detail->produit()->associate($produit);
            $detail->save();
        }
    }

    protected function validationRules($factureId = null)
    {
        $numeroRule = 'required|max:50|unique:factures,numero';
        if ($factureId) {
            $numeroRule .= ',' . $factureId;
        }

        return [
            'numero' => $numeroRule,
            'date_emission' => 'required|date',
            'client' => 'required|array',
            'client.identifiant' => 'required|max:50',
            'client.nom' => 'required|max:100',
            'client.email' => 'nullable|email|max:100',
            'details' => 'nullable|array',
            'details.*.produit' => 'required|array',
            'details.*.produit.reference' => 'required|max:50',
            'details.*.produit.designation' => 'required|max:100',
            'details.*.produit.prix_unitaire' => 'required|numeric|min:0',
            'details.*.quantite' => 'required|integer|min:1',
            'details.*.prix_unitaire' => 'required|numeric|min:0',
        ];
    }

    protected function badRequest($message)
    {
        return response()->json(['message' => $message], 400);
    }

    protected function notFound($message)
    {
        return response()->json(['message' => $message], 404);
    }
}

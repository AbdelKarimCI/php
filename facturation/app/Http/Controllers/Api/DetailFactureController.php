<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailFacture;
use App\Models\Facture;
use App\Models\Produit;
use App\Services\DtoMapper;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DetailFactureController extends Controller
{
    public function index($numero)
    {
        if (empty($numero)) {
            return $this->badRequest("Numero de facture requis.");
        }

        $facture = $this->findFacture($numero);
        if (!$facture) {
            return response()->json([], 200);
        }

        $payload = $facture->details
            ->map(function (DetailFacture $detail) {
                return DtoMapper::detailToDto($detail);
            })
            ->values();

        return response()->json($payload, 200);
    }

    public function show($numero, $reference)
    {
        if (empty($numero)) {
            return $this->badRequest("Numero de facture requis.");
        }

        if (empty($reference)) {
            return $this->badRequest("Reference du produit requise.");
        }

        $detail = $this->findDetail($numero, $reference);
        if (!$detail) {
            return $this->notFound("Detail introuvable.");
        }

        return response()->json(DtoMapper::detailToDto($detail), 200);
    }

    public function store(Request $request, $numero)
    {
        if (empty($numero)) {
            return $this->badRequest("Numero de facture requis.");
        }

        $facture = $this->findFacture($numero);
        if (!$facture) {
            return $this->notFound("Facture introuvable.");
        }

        $raw = $this->payload($request);
        $normalized = DtoMapper::normalizePayload($raw);

        $validator = Validator::make($normalized, $this->validationRules());
        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        try {
            $data = DtoMapper::detailFromPayload($raw);
        } catch (Exception $ex) {
            return $this->badRequest($ex->getMessage());
        }

        if (empty($data['produit'])) {
            return $this->badRequest("Detail requis.");
        }

        if ($this->findDetail($numero, $data['produit']['reference'])) {
            return $this->badRequest("Detail deja existant pour ce produit.");
        }

        $detail = DB::transaction(function () use ($facture, $data) {
            $produit = $this->ensureProduit($data['produit']);

            $prixUnitaire = $data['prix_unitaire'] !== null
                ? $data['prix_unitaire']
                : $produit->prix_unitaire;

            $detail = new DetailFacture([
                'produit_reference' => $produit->reference,
                'designation' => $data['produit']['designation'],
                'prix_unitaire' => $prixUnitaire,
                'quantite' => $data['quantite'],
                'total_ligne' => $prixUnitaire * $data['quantite'],
            ]);

            $detail->facture()->associate($facture);
            $detail->produit()->associate($produit);
            $detail->save();

            $facture->recalculateTotal();

            return $detail->fresh();
        });

        return response()
            ->json(DtoMapper::detailToDto($detail), 201)
            ->header('Location', url('api/factures/' . $numero . '/details/' . $detail->produit_reference));
    }

    public function update(Request $request, $numero, $reference)
    {
        if (empty($numero)) {
            return $this->badRequest("Numero de facture requis.");
        }

        if (empty($reference)) {
            return $this->badRequest("Reference du produit requise.");
        }

        $facture = $this->findFacture($numero);
        if (!$facture) {
            return $this->notFound("Facture introuvable.");
        }

        $detail = $this->findDetail($numero, $reference);
        if (!$detail) {
            return $this->notFound("Detail introuvable.");
        }

        $raw = $this->payload($request);
        $normalized = DtoMapper::normalizePayload($raw);

        $payloadReference = isset($normalized['produit']['reference'])
            ? $normalized['produit']['reference']
            : null;

        if (!empty($payloadReference) && strcasecmp($payloadReference, $reference) !== 0) {
            return $this->badRequest("La reference de l'URL ne correspond pas au corps de la requete.");
        }

        $validator = Validator::make($normalized, $this->validationRules());
        if ($validator->fails()) {
            return $this->badRequest($validator->errors()->first());
        }

        try {
            $data = DtoMapper::detailFromPayload($raw);
        } catch (Exception $ex) {
            return $this->badRequest($ex->getMessage());
        }

        if (empty($data['produit'])) {
            return $this->badRequest("Detail requis.");
        }

        $detail = DB::transaction(function () use ($facture, $detail, $data) {
            $produit = $this->ensureProduit($data['produit']);

            $prixUnitaire = $data['prix_unitaire'] !== null
                ? $data['prix_unitaire']
                : $produit->prix_unitaire;

            $detail->produit()->associate($produit);
            $detail->produit_reference = $produit->reference;
            $detail->designation = $data['produit']['designation'];
            $detail->prix_unitaire = $prixUnitaire;
            $detail->quantite = $data['quantite'];
            $detail->total_ligne = $prixUnitaire * $data['quantite'];
            $detail->save();

            $facture->recalculateTotal();

            return $detail->fresh();
        });

        return response()->json(DtoMapper::detailToDto($detail), 200);
    }

    public function destroy($numero, $reference)
    {
        if (empty($numero)) {
            return $this->badRequest("Numero de facture requis.");
        }

        if (empty($reference)) {
            return $this->badRequest("Reference du produit requise.");
        }

        $facture = $this->findFacture($numero);
        if (!$facture) {
            return response()->json(null, 204);
        }

        $detail = $this->findDetail($numero, $reference);
        if ($detail) {
            DB::transaction(function () use ($facture, $detail) {
                $detail->delete();
                $facture->recalculateTotal();
            });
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

    protected function findFacture($numero)
    {
        return Facture::with('details')
            ->where('numero', $numero)
            ->first();
    }

    protected function findDetail($numero, $reference)
    {
        $facture = $this->findFacture($numero);

        if (!$facture) {
            return null;
        }

        return $facture->details
            ->first(function (DetailFacture $detail) use ($reference) {
                return strcasecmp($detail->produit_reference, $reference) === 0;
            });
    }

    protected function ensureProduit(array $data)
    {
        $produit = Produit::firstOrNew(['reference' => $data['reference']]);
        $produit->designation = $data['designation'];
        $produit->prix_unitaire = $data['prix_unitaire'];
        $produit->save();

        return $produit;
    }

    protected function validationRules()
    {
        return [
            'produit' => 'required|array',
            'produit.reference' => 'required|max:50',
            'produit.designation' => 'required|max:100',
            'produit.prix_unitaire' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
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

<?php

namespace App\Http\Controllers\Billing;

use App\Enums\FactureStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFactureRequest;
use App\Http\Requests\UpdateFactureRequest;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FactureController extends Controller
{
    public function index(): View
    {
        $factures = Facture::with('client')
            ->orderByDesc('date_emission')
            ->paginate(10);

        $stats = [
            'total' => Facture::count(),
            'draft' => Facture::where('etat', FactureStatus::Draft)->count(),
            'sent' => Facture::where('etat', FactureStatus::Sent)->count(),
            'paid' => Facture::where('etat', FactureStatus::Paid)->count(),
        ];

        return view('factures.index', compact('factures', 'stats'));
    }

    public function create(): View
    {
        return $this->formView(new Facture(), FactureStatus::Draft);
    }

    public function store(StoreFactureRequest $request): RedirectResponse
    {
        $facture = DB::transaction(function () use ($request) {
            $payload = Arr::except($request->validated(), ['details']);

            if (($payload['etat'] ?? null) === FactureStatus::Paid->value && empty($payload['date_paiement'])) {
                $payload['date_paiement'] = Carbon::now();
            }

            $facture = Facture::create($payload + ['total_ht' => 0]);
            $this->syncDetails($facture, $request->sanitizedDetails());
            $facture->recalculateTotal();

            return $facture;
        });

        return redirect()
            ->route('factures.show', $facture)
            ->with('status', 'Facture créée.');
    }

    public function show(Facture $facture): View
    {
        $facture->load(['client', 'details']);

        return view('factures.show', compact('facture'));
    }

    public function edit(Facture $facture): View
    {
        $facture->loadMissing('details');

        return $this->formView($facture, $facture->etat ?? FactureStatus::Draft);
    }

    public function update(UpdateFactureRequest $request, Facture $facture): RedirectResponse
    {
        DB::transaction(function () use ($request, $facture) {
            $payload = Arr::except($request->validated(), ['details']);

            if (($payload['etat'] ?? $facture->etat?->value) === FactureStatus::Paid->value && empty($payload['date_paiement'])) {
                $payload['date_paiement'] = Carbon::now();
            }

            $facture->update($payload);
            $this->syncDetails($facture, $request->sanitizedDetails());
            $facture->recalculateTotal();
        });

        return redirect()
            ->route('factures.show', $facture)
            ->with('status', 'Facture mise à jour.');
    }

    public function destroy(Facture $facture): RedirectResponse
    {
        $facture->delete();

        return redirect()
            ->route('factures.index')
            ->with('status', 'Facture supprimée.');
    }

    protected function syncDetails(Facture $facture, array $details): void
    {
        $facture->details()->delete();

        $facture->details()->createMany(array_map(
            fn (array $detail) => Arr::only($detail, ['produit_reference', 'designation', 'prix_unitaire', 'quantite', 'total_ligne']),
            $details
        ));

        $created = $facture->details()->get();

        foreach ($created as $detail) {
            $matching = collect($details)->firstWhere('produit_reference', $detail->produit_reference);
            if ($matching && ! empty($matching['produit_id'])) {
                $detail->produit()->associate($matching['produit_id']);
                $detail->save();
            }
        }
    }

    protected function formView(Facture $facture, FactureStatus $defaultStatus): View
    {
        $clients = Client::orderBy('nom')->get();
        $produits = Produit::orderBy('designation')->get();
        $statuses = FactureStatus::cases();

        $formData = [
            'facture' => [
                'id' => $facture->id,
                'numero' => $facture->numero,
                'client_id' => $facture->client_id,
                'etat' => $facture->etat?->value ?? $defaultStatus->value,
                'date_emission' => $facture->date_emission?->toDateString(),
                'date_paiement' => $facture->date_paiement?->toDateString(),
            ],
            'details' => ($facture->relationLoaded('details') ? $facture->details : $facture->details()->get())
                ->map(fn ($detail) => [
                    'id' => $detail->id,
                    'produit_reference' => $detail->produit_reference,
                    'designation' => $detail->designation,
                    'prix_unitaire' => (float) $detail->prix_unitaire,
                    'quantite' => (int) $detail->quantite,
                    'total_ligne' => (float) $detail->total_ligne,
                ])->values(),
            'clients' => $clients->map(fn ($client) => [
                'id' => $client->id,
                'identifiant' => $client->identifiant,
                'nom' => $client->nom,
            ])->values(),
            'produits' => $produits->map(fn ($produit) => [
                'id' => $produit->id,
                'reference' => $produit->reference,
                'designation' => $produit->designation,
                'prix_unitaire' => (float) $produit->prix_unitaire,
            ])->values(),
            'statuses' => array_map(fn ($status) => ['value' => $status->value, 'label' => $status->label()], $statuses),
            'defaultStatus' => $defaultStatus->value,
        ];

        return view('factures.form', [
            'facture' => $facture,
            'formData' => $formData,
        ]);
    }
}

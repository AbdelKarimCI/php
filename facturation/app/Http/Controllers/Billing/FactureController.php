<?php

namespace App\Http\Controllers\Billing;

use App\Enums\FactureStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFactureRequest;
use App\Http\Requests\UpdateFactureRequest;
use App\Models\Client;
use App\Models\Facture;
use App\Models\Produit;
use App\Services\Billing\FactureService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class FactureController extends Controller
{
    public function __construct(private readonly FactureService $factureService)
    {
    }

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
        $payload = $request->validated();
        $payload['details'] = $request->sanitizedDetails();

        $facture = $this->factureService->create($payload);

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
        $payload = $request->validated();
        $payload['details'] = $request->sanitizedDetails();

        $this->factureService->update($facture, $payload);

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

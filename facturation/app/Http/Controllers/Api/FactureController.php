<?php

namespace App\Http\Controllers\Api;

use App\Enums\FactureStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFactureRequest;
use App\Http\Requests\UpdateFactureRequest;
use App\Http\Resources\FactureResource;
use App\Models\Facture;
use App\Services\Billing\FactureService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class FactureController extends Controller
{
    public function __construct(private readonly FactureService $factureService)
    {
    }

    protected function routePrefix(): string
    {
        return 'api.';
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $factures = Facture::query()
            ->with(['client'])
            ->when($request->string('status')->toString(), function ($query, $status) {
                if (FactureStatus::tryFrom($status)) {
                    $query->where('etat', $status);
                }
            })
            ->when($request->string('client')->toString(), function ($query, $client) {
                $query->whereHas('client', function ($clientQuery) use ($client) {
                    $clientQuery->where('identifiant', 'like', "%{$client}%")
                        ->orWhere('nom', 'like', "%{$client}%");
                });
            })
            ->when($request->date('from'), function ($query, Carbon $from) {
                $query->whereDate('date_emission', '>=', $from);
            })
            ->when($request->date('to'), function ($query, Carbon $to) {
                $query->whereDate('date_emission', '<=', $to);
            })
            ->orderByDesc('date_emission')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return FactureResource::collection($factures);
    }

    public function store(StoreFactureRequest $request): Response
    {
        $payload = $request->validated();
        $payload['details'] = $request->sanitizedDetails();

        $facture = $this->factureService->create($payload);

        return FactureResource::make($facture)
            ->response()
            ->setStatusCode(201)
            ->header('Location', route($this->routePrefix() . 'factures.show', $facture));
    }

    public function show(Facture $facture): FactureResource
    {
        $facture->loadMissing(['client', 'details']);

        return FactureResource::make($facture);
    }

    public function update(UpdateFactureRequest $request, Facture $facture): FactureResource
    {
        $payload = $request->validated();
        $payload['details'] = $request->sanitizedDetails();

        $facture = $this->factureService->update($facture, $payload);

        return FactureResource::make($facture);
    }

    public function destroy(Facture $facture): Response
    {
        $facture->delete();

        return response()->noContent();
    }
}

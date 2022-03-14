<?php

namespace App\Http\Controllers\Api;

use App\Enums\FactureStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFactureRequest;
use App\Http\Requests\UpdateFactureRequest;
use App\Http\Resources\FactureResource;
use App\Models\Facture;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FactureController extends Controller
{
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
            ->when($request->date('from'), function ($query, CarbonInterface $from) {
                $query->whereDate('date_emission', '>=', $from);
            })
            ->when($request->date('to'), function ($query, CarbonInterface $to) {
                $query->whereDate('date_emission', '<=', $to);
            })
            ->orderByDesc('date_emission')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return FactureResource::collection($factures);
    }

    public function store(StoreFactureRequest $request): Response
    {
        $facture = DB::transaction(function () use ($request) {
            $payload = Arr::except($request->validated(), ['details']);

            if (($payload['etat'] ?? null) === FactureStatus::Paid->value && empty($payload['date_paiement'])) {
                $payload['date_paiement'] = Carbon::now();
            }

            $facture = Facture::create($payload + ['total_ht' => 0]);

            $this->syncDetails($facture, $request->sanitizedDetails());

            $facture->recalculateTotal();

            return $facture->fresh(['client', 'details']);
        });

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
        $facture = DB::transaction(function () use ($request, $facture) {
            $payload = Arr::except($request->validated(), ['details']);

            if (($payload['etat'] ?? $facture->etat?->value) === FactureStatus::Paid->value && empty($payload['date_paiement'])) {
                $payload['date_paiement'] = Carbon::now();
            }

            $facture->update($payload);

            $this->syncDetails($facture, $request->sanitizedDetails());

            $facture->recalculateTotal();

            return $facture->fresh(['client', 'details']);
        });

        return FactureResource::make($facture);
    }

    public function destroy(Facture $facture): Response
    {
        $facture->delete();

        return response()->noContent();
    }

    protected function syncDetails(Facture $facture, array $details): void
    {
        $facture->details()->delete();

        $facture->details()->createMany(array_map(function (array $detail) {
            return Arr::except($detail, ['produit_id']);
        }, $details));

        $created = $facture->details()->get();

        foreach ($created as $detail) {
            $matching = Collection::make($details)->firstWhere('produit_reference', $detail->produit_reference);
            if ($matching && ! empty($matching['produit_id'])) {
                $detail->produit()->associate($matching['produit_id']);
                $detail->save();
            }
        }
    }
}

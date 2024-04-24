<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\DetailFacture;
use App\Models\Facture;
use App\Models\Produit;
use App\Services\Billing\FactureService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class BillingCrudCommand extends Command
{
    protected $signature = 'billing:crud
        {entity : clients|produits|factures|details}
        {action : list|show|create|update|delete}
        {identifier? : Identifiant principal (ID ou numéro de facture)}
        {--detail= : Référence produit du détail (pour l\'entité details)}
        {--data= : Charge utile JSON pour les créations ou mises à jour}';

    protected $description = 'Gère les opérations CRUD de facturation (clients, produits, factures et détails) depuis la console.';

    public function __construct(private readonly FactureService $factureService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        return match (strtolower($this->argument('entity'))) {
            'clients' => $this->handleClients(),
            'produits' => $this->handleProduits(),
            'factures' => $this->handleFactures(),
            'details' => $this->handleDetails(),
            default => $this->error('Entité inconnue.') ?? self::INVALID,
        };
    }

    protected function handleClients(): int
    {
        return match (strtolower($this->argument('action'))) {
            'list' => $this->listClients(),
            'show' => $this->showClient(),
            'create' => $this->createClient(),
            'update' => $this->updateClient(),
            'delete' => $this->deleteClient(),
            default => $this->error('Action non supportée pour les clients.') ?? self::INVALID,
        };
    }

    protected function handleProduits(): int
    {
        return match (strtolower($this->argument('action'))) {
            'list' => $this->listProduits(),
            'show' => $this->showProduit(),
            'create' => $this->createProduit(),
            'update' => $this->updateProduit(),
            'delete' => $this->deleteProduit(),
            default => $this->error('Action non supportée pour les produits.') ?? self::INVALID,
        };
    }

    protected function handleFactures(): int
    {
        return match (strtolower($this->argument('action'))) {
            'list' => $this->listFactures(),
            'show' => $this->showFacture(),
            'create' => $this->createFacture(),
            'update' => $this->updateFacture(),
            'delete' => $this->deleteFacture(),
            default => $this->error('Action non supportée pour les factures.') ?? self::INVALID,
        };
    }

    protected function handleDetails(): int
    {
        return match (strtolower($this->argument('action'))) {
            'list' => $this->listDetails(),
            'show' => $this->showDetail(),
            'create' => $this->createDetail(),
            'update' => $this->updateDetail(),
            'delete' => $this->deleteDetail(),
            default => $this->error('Action non supportée pour les détails de facture.') ?? self::INVALID,
        };
    }

    protected function listClients(): int
    {
        $clients = Client::orderBy('nom')->get(['id', 'identifiant', 'nom', 'email']);

        if ($clients->isEmpty()) {
            $this->warn('Aucun client enregistré.');
            return self::SUCCESS;
        }

        $this->table(['ID', 'Identifiant', 'Nom', 'Email'], $clients->toArray());

        return self::SUCCESS;
    }

    protected function showClient(): int
    {
        $client = $this->findClient();

        $this->info("Client #{$client->id}");
        $this->line("Identifiant : {$client->identifiant}");
        $this->line("Nom : {$client->nom}");
        $this->line('Email : ' . ($client->email ?? '—'));

        return self::SUCCESS;
    }

    protected function createClient(): int
    {
        $payload = $this->jsonPayload();

        $payload['identifiant'] ??= $this->ask('Identifiant du client');
        $payload['nom'] ??= $this->ask('Nom complet du client');
        $payload['email'] ??= $this->ask('Email (laisser vide pour aucun)', default: '');

        $client = Client::create([
            'identifiant' => $payload['identifiant'],
            'nom' => $payload['nom'],
            'email' => $payload['email'] ?: null,
        ]);

        $this->info("Client {$client->identifiant} créé (ID {$client->id}).");

        return self::SUCCESS;
    }

    protected function updateClient(): int
    {
        $client = $this->findClient();
        $payload = $this->jsonPayload();

        $identifiant = $payload['identifiant'] ?? $this->ask('Identifiant', default: $client->identifiant);
        $nom = $payload['nom'] ?? $this->ask('Nom', default: $client->nom);
        $email = array_key_exists('email', $payload)
            ? $payload['email']
            : $this->ask('Email (laisser vide pour aucun)', default: $client->email ?? '');

        $client->update([
            'identifiant' => $identifiant,
            'nom' => $nom,
            'email' => $email ?: null,
        ]);

        $this->info("Client {$client->identifiant} mis à jour.");

        return self::SUCCESS;
    }

    protected function deleteClient(): int
    {
        $client = $this->findClient();

        if (! $this->confirm("Supprimer le client {$client->identifiant} ?", true)) {
            $this->comment('Suppression annulée.');
            return self::SUCCESS;
        }

        $client->delete();

        $this->info('Client supprimé.');

        return self::SUCCESS;
    }

    protected function listProduits(): int
    {
        $produits = Produit::orderBy('designation')->get(['id', 'reference', 'designation', 'prix_unitaire']);

        if ($produits->isEmpty()) {
            $this->warn('Aucun produit enregistré.');
            return self::SUCCESS;
        }

        $rows = $produits->map(fn (Produit $produit) => [
            'id' => $produit->id,
            'reference' => $produit->reference,
            'designation' => $produit->designation,
            'prix_unitaire' => number_format((float) $produit->prix_unitaire, 2, ',', ' '),
        ]);

        $this->table(['ID', 'Référence', 'Désignation', 'Prix HT'], $rows);

        return self::SUCCESS;
    }

    protected function showProduit(): int
    {
        $produit = $this->findProduit();

        $this->info("Produit #{$produit->id}");
        $this->line("Référence : {$produit->reference}");
        $this->line("Désignation : {$produit->designation}");
        $this->line('Prix unitaire HT : ' . number_format((float) $produit->prix_unitaire, 2, ',', ' ') . ' €');

        return self::SUCCESS;
    }

    protected function createProduit(): int
    {
        $payload = $this->jsonPayload();

        $payload['reference'] ??= $this->ask('Référence produit');
        $payload['designation'] ??= $this->ask('Désignation');
        $payload['prix_unitaire'] ??= (float) $this->ask('Prix unitaire HT');

        $produit = Produit::create([
            'reference' => $payload['reference'],
            'designation' => $payload['designation'],
            'prix_unitaire' => $payload['prix_unitaire'],
        ]);

        $this->info("Produit {$produit->reference} créé (ID {$produit->id}).");

        return self::SUCCESS;
    }

    protected function updateProduit(): int
    {
        $produit = $this->findProduit();
        $payload = $this->jsonPayload();

        $reference = $payload['reference'] ?? $this->ask('Référence', default: $produit->reference);
        $designation = $payload['designation'] ?? $this->ask('Désignation', default: $produit->designation);
        $prix = array_key_exists('prix_unitaire', $payload)
            ? (float) $payload['prix_unitaire']
            : (float) $this->ask('Prix unitaire HT', default: $produit->prix_unitaire);

        $produit->update([
            'reference' => $reference,
            'designation' => $designation,
            'prix_unitaire' => $prix,
        ]);

        $this->info("Produit {$produit->reference} mis à jour.");

        return self::SUCCESS;
    }

    protected function deleteProduit(): int
    {
        $produit = $this->findProduit();

        if (! $this->confirm("Supprimer le produit {$produit->reference} ?", true)) {
            $this->comment('Suppression annulée.');
            return self::SUCCESS;
        }

        $produit->delete();

        $this->info('Produit supprimé.');

        return self::SUCCESS;
    }

    protected function listFactures(): int
    {
        $factures = Facture::with('client')
            ->orderByDesc('date_emission')
            ->limit(20)
            ->get();

        if ($factures->isEmpty()) {
            $this->warn('Aucune facture disponible.');
            return self::SUCCESS;
        }

        $rows = $factures->map(fn (Facture $facture) => [
            'numero' => $facture->numero,
            'client' => $facture->client?->nom ?? '—',
            'etat' => $facture->etat?->label() ?? 'Inconnu',
            'total_ht' => number_format((float) $facture->total_ht, 2, ',', ' ') . ' €',
            'date_emission' => optional($facture->date_emission)->toDateString(),
        ]);

        $this->table(['Numéro', 'Client', 'État', 'Total HT', 'Émise le'], $rows);

        return self::SUCCESS;
    }

    protected function showFacture(): int
    {
        $facture = $this->findFacture();
        $facture->loadMissing(['client', 'details']);

        $this->info("Facture {$facture->numero}");
        $this->line('Client : ' . ($facture->client?->nom ?? '—'));
        $this->line('État : ' . ($facture->etat?->label() ?? 'Inconnu'));
        $this->line('Total HT : ' . number_format((float) $facture->total_ht, 2, ',', ' ') . ' €');
        $this->line('Émise le : ' . optional($facture->date_emission)->toDateString());
        if ($facture->date_paiement) {
            $this->line('Payée le : ' . $facture->date_paiement->toDateString());
        }

        if ($facture->details->isNotEmpty()) {
            $this->newLine();
            $this->info('Détails :');
            $this->table(
                ['Référence', 'Désignation', 'Quantité', 'PU', 'Total'],
                $facture->details->map(fn (DetailFacture $detail) => [
                    $detail->produit_reference,
                    $detail->designation,
                    $detail->quantite,
                    number_format((float) $detail->prix_unitaire, 2, ',', ' ') . ' €',
                    number_format((float) $detail->total_ligne, 2, ',', ' ') . ' €',
                ])
            );
        }

        return self::SUCCESS;
    }

    protected function createFacture(): int
    {
        $payload = $this->jsonPayload();
        if (empty($payload)) {
            $this->error('Veuillez fournir une charge utile JSON via --data pour créer une facture (voir la documentation).');
            return self::INVALID;
        }

        if (empty($payload['details'])) {
            $this->error('La facture doit contenir au moins un détail.');
            return self::INVALID;
        }

        $payload['details'] = $this->factureService->normalizeDetails($payload['details']);

        $facture = $this->factureService->create($payload);

        $this->info("Facture {$facture->numero} créée.");

        return self::SUCCESS;
    }

    protected function updateFacture(): int
    {
        $facture = $this->findFacture();
        $payload = $this->jsonPayload();

        if (empty($payload)) {
            $this->error('Veuillez fournir des données JSON via --data pour mettre à jour la facture.');
            return self::INVALID;
        }

        if (isset($payload['details'])) {
            $payload['details'] = $this->factureService->normalizeDetails($payload['details']);
        }

        $payload = array_merge([
            'numero' => $facture->numero,
            'client_id' => $facture->client_id,
            'date_emission' => optional($facture->date_emission)->toDateString(),
            'etat' => $facture->etat?->value,
            'date_paiement' => optional($facture->date_paiement)->toDateString(),
        ], $payload);

        $this->factureService->update($facture, $payload);

        $this->info("Facture {$facture->numero} mise à jour.");

        return self::SUCCESS;
    }

    protected function deleteFacture(): int
    {
        $facture = $this->findFacture();

        if (! $this->confirm("Supprimer la facture {$facture->numero} ?", true)) {
            $this->comment('Suppression annulée.');
            return self::SUCCESS;
        }

        $facture->delete();

        $this->info('Facture supprimée.');

        return self::SUCCESS;
    }

    protected function listDetails(): int
    {
        $facture = $this->findFacture();
        $details = $facture->details()->orderBy('produit_reference')->get();

        if ($details->isEmpty()) {
            $this->warn("Aucun détail pour la facture {$facture->numero}.");
            return self::SUCCESS;
        }

        $this->table(
            ['Référence', 'Désignation', 'Quantité', 'Prix', 'Total'],
            $details->map(fn (DetailFacture $detail) => [
                $detail->produit_reference,
                $detail->designation,
                $detail->quantite,
                number_format((float) $detail->prix_unitaire, 2, ',', ' ') . ' €',
                number_format((float) $detail->total_ligne, 2, ',', ' ') . ' €',
            ])
        );

        return self::SUCCESS;
    }

    protected function showDetail(): int
    {
        $facture = $this->findFacture();
        $reference = $this->option('detail');

        if (! $reference) {
            $this->error('Veuillez préciser --detail=<référence produit>.');
            return self::INVALID;
        }

        $detail = $facture->details()->where('produit_reference', $reference)->first();

        if (! $detail) {
            throw new ModelNotFoundException("Détail {$reference} introuvable pour la facture {$facture->numero}.");
        }

        $this->info("Détail {$reference} de la facture {$facture->numero}");
        $this->line("Désignation : {$detail->designation}");
        $this->line("Quantité : {$detail->quantite}");
        $this->line('Prix unitaire HT : ' . number_format((float) $detail->prix_unitaire, 2, ',', ' ') . ' €');
        $this->line('Total ligne HT : ' . number_format((float) $detail->total_ligne, 2, ',', ' ') . ' €');

        return self::SUCCESS;
    }

    protected function createDetail(): int
    {
        $facture = $this->findFacture();
        $payload = $this->jsonPayload();

        if (empty($payload)) {
            $this->error('Veuillez fournir les informations du détail via --data (produit_reference, quantite, prix_unitaire...).');
            return self::INVALID;
        }

        $details = $facture->details()->get()->map(function (DetailFacture $detail) {
            return [
                'produit_reference' => $detail->produit_reference,
                'designation' => $detail->designation,
                'prix_unitaire' => (float) $detail->prix_unitaire,
                'quantite' => (int) $detail->quantite,
            ];
        })->toArray();

        $details[] = $payload;

        $this->factureService->update($facture, [
            'numero' => $facture->numero,
            'client_id' => $facture->client_id,
            'date_emission' => optional($facture->date_emission)->toDateString(),
            'etat' => $facture->etat?->value,
            'date_paiement' => optional($facture->date_paiement)->toDateString(),
            'details' => $this->factureService->normalizeDetails($details),
        ]);

        $this->info('Détail ajouté et total recalculé.');

        return self::SUCCESS;
    }

    protected function updateDetail(): int
    {
        $facture = $this->findFacture();
        $reference = $this->option('detail');

        if (! $reference) {
            $this->error('Veuillez préciser --detail=<référence produit>.');
            return self::INVALID;
        }

        $payload = $this->jsonPayload();

        if (empty($payload)) {
            $this->error('Veuillez fournir les nouvelles valeurs via --data.');
            return self::INVALID;
        }

        $details = $facture->details()->get()->map(function (DetailFacture $detail) use ($reference, $payload) {
            if ($detail->produit_reference !== $reference) {
                return [
                    'produit_reference' => $detail->produit_reference,
                    'designation' => $detail->designation,
                    'prix_unitaire' => (float) $detail->prix_unitaire,
                    'quantite' => (int) $detail->quantite,
                ];
            }

            return array_merge([
                'produit_reference' => $detail->produit_reference,
                'designation' => $detail->designation,
                'prix_unitaire' => (float) $detail->prix_unitaire,
                'quantite' => (int) $detail->quantite,
            ], $payload);
        })->toArray();

        $this->factureService->update($facture, [
            'numero' => $facture->numero,
            'client_id' => $facture->client_id,
            'date_emission' => optional($facture->date_emission)->toDateString(),
            'etat' => $facture->etat?->value,
            'date_paiement' => optional($facture->date_paiement)->toDateString(),
            'details' => $this->factureService->normalizeDetails($details),
        ]);

        $this->info("Détail {$reference} mis à jour.");

        return self::SUCCESS;
    }

    protected function deleteDetail(): int
    {
        $facture = $this->findFacture();
        $reference = $this->option('detail');

        if (! $reference) {
            $this->error('Veuillez préciser --detail=<référence produit>.');
            return self::INVALID;
        }

        if (! $this->confirm("Supprimer le détail {$reference} ?", true)) {
            $this->comment('Suppression annulée.');
            return self::SUCCESS;
        }

        $details = $facture->details()->where('produit_reference', '!=', $reference)->get()->map(function (DetailFacture $detail) {
            return [
                'produit_reference' => $detail->produit_reference,
                'designation' => $detail->designation,
                'prix_unitaire' => (float) $detail->prix_unitaire,
                'quantite' => (int) $detail->quantite,
            ];
        })->toArray();

        $this->factureService->update($facture, [
            'numero' => $facture->numero,
            'client_id' => $facture->client_id,
            'date_emission' => optional($facture->date_emission)->toDateString(),
            'etat' => $facture->etat?->value,
            'date_paiement' => optional($facture->date_paiement)->toDateString(),
            'details' => $this->factureService->normalizeDetails($details),
        ]);

        $this->info("Détail {$reference} supprimé.");

        return self::SUCCESS;
    }

    protected function findClient(): Client
    {
        $identifier = $this->argument('identifier');

        if (! $identifier) {
            throw new InvalidArgumentException('Veuillez fournir un identifiant (ID numérique ou identifiant métier).');
        }

        return Client::query()
            ->when(is_numeric($identifier), fn ($query) => $query->where('id', (int) $identifier))
            ->when(! is_numeric($identifier), fn ($query) => $query->where('identifiant', $identifier))
            ->firstOrFail();
    }

    protected function findProduit(): Produit
    {
        $identifier = $this->argument('identifier');

        if (! $identifier) {
            throw new InvalidArgumentException('Veuillez fournir un identifiant (ID numérique ou référence produit).');
        }

        return Produit::query()
            ->when(is_numeric($identifier), fn ($query) => $query->where('id', (int) $identifier))
            ->when(! is_numeric($identifier), fn ($query) => $query->where('reference', $identifier))
            ->firstOrFail();
    }

    protected function findFacture(): Facture
    {
        $identifier = $this->argument('identifier');

        if (! $identifier) {
            throw new InvalidArgumentException('Veuillez indiquer le numéro de facture en argument.');
        }

        return Facture::where('numero', $identifier)->firstOrFail();
    }

    protected function jsonPayload(): array
    {
        $data = $this->option('data');

        if (empty($data)) {
            return [];
        }

        $decoded = json_decode($data, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            throw new InvalidArgumentException('Le paramètre --data doit contenir un JSON valide.');
        }

        return $decoded;
    }
}

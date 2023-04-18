<?php

namespace App\Console\Commands;

use App\Enums\FactureStatus;
use App\Models\Client;
use App\Models\DetailFacture;
use App\Models\Facture;
use App\Models\Produit;
use Carbon\CarbonImmutable;
use Illuminate\Console\Attributes\AsCommand;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'billing:interactive', description: 'Assistant interactif pour gérer clients, produits et factures')]
class BillingInteractiveCommand extends Command
{
    protected $signature = 'billing:interactive';

    public function handle(): int
    {
        $io = new SymfonyStyle($this->input, $this->output);
        $io->title('Gestion interactive de facturation');

        while (true) {
            $choice = $io->choice('Action', [
                'Lister les clients',
                'Créer un client',
                'Modifier un client',
                'Supprimer un client',
                'Lister les produits',
                'Créer un produit',
                'Modifier un produit',
                'Supprimer un produit',
                'Lister les factures',
                'Créer une facture',
                'Ajouter une ligne à une facture',
                'Modifier une ligne de facture',
                'Supprimer une ligne de facture',
                'Marquer une facture payée',
                'Supprimer une facture',
                'Quitter',
            ]);

            if ($choice === 'Quitter') {
                break;
            }

            try {
                match ($choice) {
                    'Lister les clients' => $this->listClients($io),
                    'Créer un client' => $this->createClient($io),
                    'Modifier un client' => $this->updateClient($io),
                    'Supprimer un client' => $this->deleteClient($io),
                    'Lister les produits' => $this->listProduits($io),
                    'Créer un produit' => $this->createProduit($io),
                    'Modifier un produit' => $this->updateProduit($io),
                    'Supprimer un produit' => $this->deleteProduit($io),
                    'Lister les factures' => $this->listFactures($io),
                    'Créer une facture' => $this->createFacture($io),
                    'Ajouter une ligne à une facture' => $this->addDetailToFacture($io),
                    'Modifier une ligne de facture' => $this->updateDetail($io),
                    'Supprimer une ligne de facture' => $this->deleteDetail($io),
                    'Marquer une facture payée' => $this->markInvoicePaid($io),
                    'Supprimer une facture' => $this->deleteFacture($io),
                    default => null,
                };
            } catch (\Throwable $exception) {
                $io->error($exception->getMessage());
            }
        }

        $io->success('À bientôt !');

        return self::SUCCESS;
    }

    protected function listClients(SymfonyStyle $io): void
    {
        $clients = Client::orderBy('identifiant')->get(['identifiant', 'nom', 'email']);

        if ($clients->isEmpty()) {
            $io->warning('Aucun client disponible.');
            return;
        }

        $io->table(['Identifiant', 'Nom', 'Email'], $clients->toArray());
    }

    protected function createClient(SymfonyStyle $io): void
    {
        $identifiant = $io->ask('Identifiant', null, function (?string $value) {
            $value = Str::upper($value ?? '');
            if ($value === '' || Client::where('identifiant', $value)->exists()) {
                throw new \RuntimeException('Identifiant obligatoire et unique.');
            }
            return $value;
        });

        $nom = $io->ask('Nom du client', null, fn (?string $value) => trim((string) $value));
        $email = $io->ask('Email (optionnel)');

        Client::create([
            'identifiant' => $identifiant,
            'nom' => $nom,
            'email' => $email,
        ]);

        $io->success('Client créé.');
    }

    protected function updateClient(SymfonyStyle $io): void
    {
        $client = $this->pickClient($io);
        if (! $client) {
            return;
        }

        $nouvelIdentifiant = Str::upper($io->ask('Identifiant', $client->identifiant));
        if ($nouvelIdentifiant !== $client->identifiant &&
            Client::where('identifiant', $nouvelIdentifiant)->whereKeyNot($client->id)->exists()
        ) {
            $io->error('Un autre client utilise déjà cet identifiant.');
            return;
        }

        $client->update([
            'identifiant' => $nouvelIdentifiant,
            'nom' => $io->ask('Nom', $client->nom),
            'email' => $io->ask('Email', $client->email),
        ]);

        $io->success('Client mis à jour.');
    }

    protected function deleteClient(SymfonyStyle $io): void
    {
        $client = $this->pickClient($io);
        if (! $client) {
            return;
        }

        if ($client->factures()->exists()) {
            $io->error('Impossible de supprimer un client qui possède des factures.');
            return;
        }

        if (! $io->confirm("Supprimer le client {$client->identifiant} ?", false)) {
            return;
        }

        $client->delete();

        $io->success('Client supprimé.');
    }

    protected function listProduits(SymfonyStyle $io): void
    {
        $produits = Produit::orderBy('reference')->get(['reference', 'designation', 'prix_unitaire']);

        if ($produits->isEmpty()) {
            $io->warning('Aucun produit enregistré.');
            return;
        }

        $io->table(
            ['Référence', 'Désignation', 'Prix (EUR)'],
            $produits->map(fn (Produit $produit) => [
                $produit->reference,
                $produit->designation,
                number_format((float) $produit->prix_unitaire, 2, ',', ' '),
            ])
        );
    }

    protected function createProduit(SymfonyStyle $io): void
    {
        $reference = $io->ask('Référence', null, function (?string $value) {
            $value = Str::upper($value ?? '');
            if ($value === '' || Produit::where('reference', $value)->exists()) {
                throw new \RuntimeException('Référence obligatoire et unique.');
            }
            return $value;
        });

        $designation = $io->ask('Désignation');
        $prix = (float) $io->ask('Prix unitaire (EUR)', '0');

        Produit::create([
            'reference' => $reference,
            'designation' => $designation,
            'prix_unitaire' => $prix,
        ]);

        $io->success('Produit créé.');
    }

    protected function updateProduit(SymfonyStyle $io): void
    {
        $produit = $this->pickProduit($io);
        if (! $produit) {
            return;
        }

        $nouvelleReference = Str::upper($io->ask('Référence', $produit->reference));
        if ($nouvelleReference !== $produit->reference &&
            Produit::where('reference', $nouvelleReference)->whereKeyNot($produit->id)->exists()
        ) {
            $io->error('Un autre produit possède déjà cette référence.');
            return;
        }

        $produit->update([
            'reference' => $nouvelleReference,
            'designation' => $io->ask('Désignation', $produit->designation),
            'prix_unitaire' => (float) $io->ask('Prix unitaire (EUR)', (string) $produit->prix_unitaire),
        ]);

        $io->success('Produit mis à jour.');
    }

    protected function deleteProduit(SymfonyStyle $io): void
    {
        $produit = $this->pickProduit($io);
        if (! $produit) {
            return;
        }

        if ($produit->details()->exists()) {
            $io->error('Ce produit est utilisé dans au moins une facture.');
            return;
        }

        if (! $io->confirm("Supprimer le produit {$produit->reference} ?", false)) {
            return;
        }

        $produit->delete();

        $io->success('Produit supprimé.');
    }

    protected function listFactures(SymfonyStyle $io): void
    {
        $factures = Facture::with('client')->orderByDesc('date_emission')->get();

        if ($factures->isEmpty()) {
            $io->warning('Aucune facture enregistrée.');
            return;
        }

        $io->table(
            ['Numéro', 'Client', 'Date', 'Statut', 'Total HT (EUR)'],
            $factures->map(fn (Facture $facture) => [
                $facture->numero,
                optional($facture->client)->nom ?? 'Client supprimé',
                optional($facture->date_emission)->format('d/m/Y'),
                $facture->etat?->label() ?? 'N/A',
                number_format((float) $facture->total_ht, 2, ',', ' '),
            ])
        );
    }

    protected function createFacture(SymfonyStyle $io): void
    {
        $client = $this->pickClient($io);
        if (! $client) {
            return;
        }

        $numero = Str::upper($io->ask('Numéro de facture', 'FA-' . now()->format('Ymd-His')));
        if (Facture::where('numero', $numero)->exists()) {
            $io->error('Une facture avec ce numéro existe déjà.');
            return;
        }

        $dateEmission = CarbonImmutable::parse(
            $io->ask("Date d'émission (YYYY-mm-dd)", now()->toDateString())
        );

        $etat = $io->choice(
            'Statut',
            array_map(fn (FactureStatus $status) => $status->value, FactureStatus::cases()),
            FactureStatus::Draft->value
        );

        $details = [];
        $io->writeln('Ajoutez les lignes de facture (laissez la référence vide pour terminer).');

        while (true) {
            $produit = $this->pickProduit($io, allowCancel: true);

            if (! $produit) {
                if (count($details) === 0) {
                    $io->error('Au moins une ligne est requise.');
                    continue;
                }
                break;
            }

            $designation = $io->ask('Désignation', $produit->designation);
            $quantite = (int) $io->ask('Quantité', '1');
            $prix = (float) $io->ask('Prix unitaire (EUR)', (string) $produit->prix_unitaire);

            $details[] = [
                'produit_id' => $produit->id,
                'produit_reference' => $produit->reference,
                'designation' => $designation,
                'prix_unitaire' => $prix,
                'quantite' => $quantite,
                'total_ligne' => round($prix * $quantite, 2),
            ];
        }

        DB::transaction(function () use ($numero, $client, $dateEmission, $etat, $details, $io) {
            $facture = Facture::create([
                'numero' => $numero,
                'client_id' => $client->id,
                'date_emission' => $dateEmission,
                'etat' => $etat,
                'total_ht' => 0,
            ]);

            foreach ($details as $detailData) {
                $detail = new DetailFacture(collect($detailData)->except(['produit_id'])->all());
                $detail->facture()->associate($facture);
                $detail->produit()->associate($detailData['produit_id']);
                $detail->save();
            }

            $facture->recalculateTotal();
        });

        $io->success('Facture créée.');
    }

    protected function addDetailToFacture(SymfonyStyle $io): void
    {
        $facture = $this->pickFacture($io, eagerLoad: true);
        if (! $facture) {
            return;
        }

        $produit = $this->pickProduit($io);
        if (! $produit) {
            return;
        }

        $designation = $io->ask('Désignation', $produit->designation);
        $quantite = (int) $io->ask('Quantité', '1');
        $prix = (float) $io->ask('Prix unitaire (EUR)', (string) $produit->prix_unitaire);

        $detail = new DetailFacture([
            'produit_reference' => $produit->reference,
            'designation' => $designation,
            'prix_unitaire' => $prix,
            'quantite' => $quantite,
            'total_ligne' => round($prix * $quantite, 2),
        ]);

        $detail->facture()->associate($facture);
        $detail->produit()->associate($produit);
        $detail->save();

        $facture->recalculateTotal();

        $io->success('Ligne ajoutée à la facture.');
    }

    protected function updateDetail(SymfonyStyle $io): void
    {
        $facture = $this->pickFacture($io, eagerLoad: true);
        if (! $facture) {
            return;
        }

        $detail = $this->pickDetail($io, $facture);
        if (! $detail) {
            return;
        }

        $nouvelleReference = Str::upper($io->ask('Référence produit', $detail->produit_reference));
        $produit = Produit::where('reference', $nouvelleReference)->first();

        if (! $produit) {
            $io->warning('Produit introuvable, la ligne conservera la référence actuelle.');
            $produit = $detail->produit;
            $nouvelleReference = $detail->produit_reference;
        }

        $designation = $io->ask('Désignation', $detail->designation);
        $prix = (float) $io->ask('Prix unitaire (EUR)', (string) ($produit->prix_unitaire ?? $detail->prix_unitaire));
        $quantite = (int) $io->ask('Quantité', (string) $detail->quantite);

        $detail->update([
            'produit_reference' => $nouvelleReference,
            'designation' => $designation,
            'prix_unitaire' => $prix,
            'quantite' => $quantite,
            'total_ligne' => round($prix * $quantite, 2),
        ]);

        if ($produit) {
            $detail->produit()->associate($produit);
            $detail->save();
        }

        $facture->recalculateTotal();

        $io->success('Ligne mise à jour.');
    }

    protected function deleteDetail(SymfonyStyle $io): void
    {
        $facture = $this->pickFacture($io, eagerLoad: true);
        if (! $facture) {
            return;
        }

        $detail = $this->pickDetail($io, $facture);
        if (! $detail) {
            return;
        }

        if (! $io->confirm("Supprimer la ligne {$detail->produit_reference} ?", false)) {
            return;
        }

        $detail->delete();
        $facture->recalculateTotal();

        $io->success('Ligne supprimée.');
    }

    protected function markInvoicePaid(SymfonyStyle $io): void
    {
        $facture = $this->pickFacture($io);
        if (! $facture) {
            return;
        }

        if ($facture->etat === FactureStatus::Paid) {
            $io->warning('Cette facture est déjà payée.');
            return;
        }

        $facture->update([
            'etat' => FactureStatus::Paid,
            'date_paiement' => now(),
        ]);

        $io->success('Facture marquée comme payée.');
    }

    protected function deleteFacture(SymfonyStyle $io): void
    {
        $facture = $this->pickFacture($io);
        if (! $facture) {
            return;
        }

        if (! $io->confirm("Supprimer la facture {$facture->numero} ?", false)) {
            return;
        }

        $facture->delete();

        $io->success('Facture supprimée.');
    }

    protected function pickClient(SymfonyStyle $io): ?Client
    {
        $clients = Client::orderBy('identifiant')->get();
        if ($clients->isEmpty()) {
            $io->warning('Aucun client disponible.');
            return null;
        }

        $choice = $io->choice(
            'Client',
            $clients->map(fn (Client $client) => "{$client->identifiant} - {$client->nom}")->toArray()
        );

        $identifiant = Str::before($choice, ' ');

        return $clients->firstWhere('identifiant', $identifiant);
    }

    protected function pickProduit(SymfonyStyle $io, bool $allowCancel = false): ?Produit
    {
        $produits = Produit::orderBy('reference')->get();
        if ($produits->isEmpty()) {
            $io->warning('Aucun produit disponible.');
            return null;
        }

        $options = $produits->map(fn (Produit $produit) => "{$produit->reference} - {$produit->designation}")->toArray();
        if ($allowCancel) {
            $options[] = 'Terminer';
        }

        $choice = $io->choice('Produit', $options);
        if ($allowCancel && $choice === 'Terminer') {
            return null;
        }

        $reference = Str::before($choice, ' ');

        return $produits->firstWhere('reference', $reference);
    }

    protected function pickFacture(SymfonyStyle $io, bool $eagerLoad = false): ?Facture
    {
        $query = Facture::query()->orderByDesc('date_emission');
        if ($eagerLoad) {
            $query->with('details');
        }

        $factures = $query->get();
        if ($factures->isEmpty()) {
            $io->warning('Aucune facture disponible.');
            return null;
        }

        $choice = $io->choice('Facture', $factures->map(fn (Facture $facture) => $facture->numero)->toArray());

        return $factures->firstWhere('numero', $choice);
    }

    protected function pickDetail(SymfonyStyle $io, Facture $facture): ?DetailFacture
    {
        $facture->loadMissing('details');
        $details = $facture->details;

        if ($details->isEmpty()) {
            $io->warning('Cette facture ne contient aucune ligne.');
            return null;
        }

        $choice = $io->choice(
            'Ligne de facture',
            $details->map(fn (DetailFacture $detail) => "{$detail->produit_reference} - {$detail->designation}")->toArray()
        );

        $reference = Str::before($choice, ' ');

        return $details->firstWhere('produit_reference', $reference);
    }
}

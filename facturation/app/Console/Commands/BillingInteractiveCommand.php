<?php

namespace App\Console\Commands;

use App\Enums\FactureStatus;
use App\Models\Client;
use App\Models\DetailFacture;
use App\Models\Facture;
use App\Models\Produit;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Style\SymfonyStyle;

class BillingInteractiveCommand extends Command
{
    protected $signature = 'billing:interactive';

    protected $description = 'Assistant interactif pour gérer clients, produits et factures';

    public function handle(): int
    {
        $io = new SymfonyStyle($this->input, $this->output);
        $io->title('Gestion interactive de facturation');

        while (true) {
            $choice = $io->choice('Action', [
                'Lister les clients',
                'Créer un client',
                'Supprimer un client',
                'Lister les produits',
                'Créer un produit',
                'Supprimer un produit',
                'Lister les factures',
                'Créer une facture',
                'Marquer une facture payée',
                'Quitter',
            ]);

            match ($choice) {
                'Lister les clients' => $this->listClients($io),
                'Créer un client' => $this->createClient($io),
                'Supprimer un client' => $this->deleteClient($io),
                'Lister les produits' => $this->listProduits($io),
                'Créer un produit' => $this->createProduit($io),
                'Supprimer un produit' => $this->deleteProduit($io),
                'Lister les factures' => $this->listFactures($io),
                'Créer une facture' => $this->createFacture($io),
                'Marquer une facture payée' => $this->markInvoicePaid($io),
                default => break 2,
            };
        }

        $io->success('À bientôt !');

        return self::SUCCESS;
    }

    protected function listClients(SymfonyStyle $io): void
    {
        $clients = Client::orderBy('identifiant')->get(['identifiant', 'nom', 'email']);
        $io->table(['Identifiant', 'Nom', 'Email'], $clients->toArray());
    }

    protected function createClient(SymfonyStyle $io): void
    {
        $identifiant = $io->ask('Identifiant', null, function (?string $value) {
            if (!$value) {
                throw new \RuntimeException('Identifiant obligatoire');
            }
            return strtoupper($value);
        });
        $nom = $io->ask('Nom du client');
        $email = $io->ask('Email (optionnel)');

        Client::create([
            'identifiant' => $identifiant,
            'nom' => $nom,
            'email' => $email,
        ]);

        $io->success('Client créé.');
    }

    protected function deleteClient(SymfonyStyle $io): void
    {
        $client = $this->pickClient($io);
        if (!$client) {
            return;
        }

        if ($client->factures()->exists()) {
            $io->error('Ce client possède des factures.');
            return;
        }

        $client->delete();
        $io->success('Client supprimé.');
    }

    protected function listProduits(SymfonyStyle $io): void
    {
        $produits = Produit::orderBy('reference')->get(['reference', 'designation', 'prix_unitaire']);
        $rows = $produits->map(fn ($produit) => [
            $produit->reference,
            $produit->designation,
            number_format($produit->prix_unitaire, 2, ',', ' ') . ' €',
        ]);
        $io->table(['Référence', 'Désignation', 'Prix'], $rows);
    }

    protected function createProduit(SymfonyStyle $io): void
    {
        $reference = $io->ask('Référence', null, fn ($value) => strtoupper($value));
        $designation = $io->ask('Désignation');
        $prix = (float) $io->ask('Prix unitaire (€)', '0');

        Produit::create([
            'reference' => $reference,
            'designation' => $designation,
            'prix_unitaire' => $prix,
        ]);

        $io->success('Produit créé.');
    }

    protected function deleteProduit(SymfonyStyle $io): void
    {
        $produit = $this->pickProduit($io);
        if (!$produit) {
            return;
        }

        if ($produit->details()->exists()) {
            $io->error('Produit utilisé dans des factures.');
            return;
        }

        $produit->delete();
        $io->success('Produit supprimé.');
    }

    protected function listFactures(SymfonyStyle $io): void
    {
        $factures = Facture::with('client')->orderByDesc('date_emission')->get();
        $rows = $factures->map(function (Facture $facture) {
            return [
                $facture->numero,
                optional($facture->client)->nom,
                $facture->date_emission?->format('d/m/Y'),
                ucfirst($facture->etat?->label() ?? $facture->etat),
                number_format($facture->total_ht, 2, ',', ' ') . ' €',
            ];
        });

        $io->table(['Numéro', 'Client', 'Date', 'Statut', 'Total HT'], $rows);
    }

    protected function createFacture(SymfonyStyle $io): void
    {
        $client = $this->pickClient($io);
        if (!$client) {
            return;
        }

        $numero = $io->ask('Numéro de facture', strtoupper('FA-' . now()->format('Ymd-His')));
        $dateEmission = Carbon::parse($io->ask('Date d\'émission (YYYY-mm-dd)', now()->toDateString()));
        $etat = $io->choice('Statut', array_map(fn ($status) => $status->value, FactureStatus::cases()), FactureStatus::Draft->value);

        $details = [];
        $io->writeln('Ajout de lignes (laisser vide la référence pour terminer)');
        while (true) {
            $produit = $this->pickProduit($io, allowCancel: true);
            if (!$produit) {
                if (!count($details)) {
                    $io->error('Au moins une ligne est requise.');
                    continue;
                }
                break;
            }

            $designation = $io->ask('Désignation', $produit->designation);
            $quantite = (int) $io->ask('Quantité', '1');
            $prix = (float) $io->ask('Prix unitaire (€)', (string) $produit->prix_unitaire);

            $details[] = [
                'produit_id' => $produit->id,
                'produit_reference' => $produit->reference,
                'designation' => $designation,
                'prix_unitaire' => $prix,
                'quantite' => $quantite,
                'total_ligne' => round($prix * $quantite, 2),
            ];
        }

        DB::transaction(function () use ($client, $numero, $dateEmission, $etat, $details) {
            $facture = Facture::create([
                'numero' => strtoupper($numero),
                'client_id' => $client->id,
                'date_emission' => $dateEmission,
                'etat' => $etat,
                'total_ht' => 0,
            ]);

            $facture->details()->createMany(array_map(fn ($detail) => Arr::except($detail, ['produit_id']), $details));

            foreach ($facture->details as $detail) {
                $matching = collect($details)->firstWhere('produit_reference', $detail->produit_reference);
                if ($matching) {
                    $detail->produit()->associate($matching['produit_id']);
                    $detail->save();
                }
            }

            $facture->recalculateTotal();
        });

        $io->success('Facture créée.');
    }

    protected function markInvoicePaid(SymfonyStyle $io): void
    {
        $facture = $this->pickFacture($io);
        if (!$facture) {
            return;
        }

        $facture->update([
            'etat' => FactureStatus::Paid,
            'date_paiement' => now(),
        ]);

        $io->success('Facture marquée comme payée.');
    }

    protected function pickClient(SymfonyStyle $io): ?Client
    {
        $clients = Client::orderBy('identifiant')->get();
        if ($clients->isEmpty()) {
            $io->warning('Aucun client.');
            return null;
        }

        $choice = $io->choice('Client', $clients->map(fn ($c) => $c->identifiant . ' - ' . $c->nom)->toArray());
        $identifiant = strtok($choice, ' ');

        return $clients->firstWhere('identifiant', $identifiant);
    }

    protected function pickProduit(SymfonyStyle $io, bool $allowCancel = false): ?Produit
    {
        $produits = Produit::orderBy('reference')->get();
        if ($produits->isEmpty()) {
            $io->warning('Aucun produit.');
            return null;
        }

        $options = $produits->map(fn ($p) => $p->reference . ' - ' . $p->designation)->toArray();
        if ($allowCancel) {
            $options[] = 'Terminer';
        }

        $choice = $io->choice('Produit', $options);
        if ($allowCancel && $choice === 'Terminer') {
            return null;
        }

        $reference = strtok($choice, ' ');

        return $produits->firstWhere('reference', $reference);
    }

    protected function pickFacture(SymfonyStyle $io): ?Facture
    {
        $factures = Facture::orderByDesc('date_emission')->get();
        if ($factures->isEmpty()) {
            $io->warning('Aucune facture.');
            return null;
        }

        $choice = $io->choice('Facture', $factures->map(fn ($f) => $f->numero)->toArray());

        return $factures->firstWhere('numero', $choice);
    }
}

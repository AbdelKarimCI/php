<?php

namespace Database\Factories;

use App\Enums\FactureStatus;
use App\Models\Client;
use App\Models\Facture;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facture>
 */
class FactureFactory extends Factory
{
    protected $model = Facture::class;

    public function definition(): array
    {
        $status = $this->faker->randomElement(FactureStatus::cases());
        $dateEmission = $this->faker->dateTimeBetween('-2 years');

        return [
            'numero' => Str::upper($this->faker->unique()->bothify('FA-####')),
            'date_emission' => $dateEmission,
            'etat' => $status,
            'date_paiement' => $status === FactureStatus::Paid ? $this->faker->dateTimeBetween($dateEmission, 'now') : null,
            'total_ht' => 0,
            'client_id' => Client::factory(),
        ];
    }
}

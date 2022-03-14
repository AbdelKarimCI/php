<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'identifiant' => Str::upper($this->faker->unique()->bothify('CL-###')),
            'nom' => $this->faker->company(),
            'email' => $this->faker->safeEmail(),
        ];
    }
}

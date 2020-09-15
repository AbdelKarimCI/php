<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->withoutForeignKeyConstraints(function () {
            $this->call([
                ClientTableSeeder::class,
                ProduitTableSeeder::class,
                FactureTableSeeder::class,
            ]);
        });

        Model::reguard();
    }

    /**
     * Execute the given callback without foreign key checks.
     *
     * @param  callable  $callback
     * @return void
     */
    protected function withoutForeignKeyConstraints(callable $callback): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        try {
            $callback();
        } finally {
            if ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
        }
    }
}

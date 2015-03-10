<?php

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder {

	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run()
	{
		Model::unguard();

		$driver = DB::getDriverName();
		if ($driver === 'mysql') {
			DB::statement('SET FOREIGN_KEY_CHECKS=0');
		}

		$this->call('ClientTableSeeder');
		$this->call('ProduitTableSeeder');
		$this->call('FactureTableSeeder');

		if ($driver === 'mysql') {
			DB::statement('SET FOREIGN_KEY_CHECKS=1');
		}

		Model::reguard();
	}

}

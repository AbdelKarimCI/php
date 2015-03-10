<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetailFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('detail_factures', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('facture_id')->unsigned();
            $table->integer('produit_id')->unsigned();
            $table->string('produit_reference', 50);
            $table->string('designation', 100);
            $table->decimal('prix_unitaire', 12, 2)->unsigned();
            $table->integer('quantite')->unsigned();
            $table->decimal('total_ligne', 14, 2)->unsigned();
            $table->timestamps();

            $table->foreign('facture_id')
                ->references('id')
                ->on('factures')
                ->onDelete('cascade');

            $table->foreign('produit_id')
                ->references('id')
                ->on('produits')
                ->onDelete('restrict');

            $table->unique(['facture_id', 'produit_reference']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('detail_factures', function (Blueprint $table) {
            $table->dropForeign('detail_factures_facture_id_foreign');
            $table->dropForeign('detail_factures_produit_id_foreign');
            $table->dropUnique('detail_factures_facture_id_produit_reference_unique');
        });

        Schema::dropIfExists('detail_factures');
    }
}

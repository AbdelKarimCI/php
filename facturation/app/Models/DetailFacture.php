<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailFacture extends Model
{
    protected $table = 'detail_factures';

    protected $fillable = [
        'produit_reference',
        'designation',
        'prix_unitaire',
        'quantite',
        'total_ligne',
    ];

    protected $touches = ['facture'];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}

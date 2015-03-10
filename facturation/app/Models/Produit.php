<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'reference',
        'designation',
        'prix_unitaire',
    ];

    public function details()
    {
        return $this->hasMany(DetailFacture::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailFacture extends Model
{
    use HasFactory;

    protected $table = 'detail_factures';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'produit_reference',
        'designation',
        'prix_unitaire',
        'quantite',
        'total_ligne',
    ];

    /**
     * @var array<int, string>
     */
    protected $touches = ['facture'];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'quantite' => 'integer',
        'total_ligne' => 'decimal:2',
    ];

    public function facture(): BelongsTo
    {
        return $this->belongsTo(Facture::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function getRouteKeyName(): string
    {
        return 'produit_reference';
    }
}

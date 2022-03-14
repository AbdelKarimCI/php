<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produit extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'reference',
        'designation',
        'prix_unitaire',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'prix_unitaire' => 'decimal:2',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(DetailFacture::class);
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'identifiant',
        'nom',
        'email',
    ];

    public function factures(): HasMany
    {
        return $this->hasMany(Facture::class);
    }

    public function getRouteKeyName(): string
    {
        return 'identifiant';
    }
}


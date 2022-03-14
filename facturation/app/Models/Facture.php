<?php

namespace App\Models;

use App\Enums\FactureStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facture extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'numero',
        'date_emission',
        'client_id',
        'total_ht',
        'etat',
        'date_paiement',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'date_emission' => 'date',
        'date_paiement' => 'datetime',
        'total_ht' => 'decimal:2',
        'etat' => FactureStatus::class,
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailFacture::class);
    }

    public function scopeNumero(Builder $query, string $numero): Builder
    {
        return $query->where('numero', $numero);
    }

    public function setDateEmissionAttribute(string|CarbonImmutable $value): void
    {
        $this->attributes['date_emission'] = $value instanceof CarbonImmutable
            ? $value
            : CarbonImmutable::parse($value);
    }

    public function recalculateTotal(): void
    {
        $this->total_ht = $this->details()->sum('total_ligne');
        $this->save();
    }

    public function getRouteKeyName(): string
    {
        return 'numero';
    }
}

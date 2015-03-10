<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'numero',
        'date_emission',
        'client_id',
        'total_ht',
    ];

    protected $dates = [
        'date_emission',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function details()
    {
        return $this->hasMany(DetailFacture::class);
    }

    public function scopeNumero($query, $numero)
    {
        return $query->where('numero', $numero);
    }

    public function setDateEmissionAttribute($value)
    {
        $this->attributes['date_emission'] = $value instanceof Carbon
            ? $value
            : Carbon::parse($value);
    }

    public function recalculateTotal()
    {
        $total = $this->details()->sum('total_ligne');
        $this->total_ht = $total;
        $this->save();
    }
}

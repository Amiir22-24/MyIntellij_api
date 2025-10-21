<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'produit',
        'quantite',
        'prix_unitaire',
        'acheteur',
        'date_vente',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getMontantTotalAttribute()
    {
        return $this->quantite * $this->prix_unitaire;
    }
}
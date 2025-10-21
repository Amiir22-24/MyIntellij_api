<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'produit',
        'quantite',
        'unite',
        'date_entree',
        'date_sortie',
        'statut',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
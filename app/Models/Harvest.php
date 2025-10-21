<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recolte extends Model
{
    use HasFactory;

    protected $fillable = [
        'culture_id',
        'user_id',
        'quantite',
        'observation',
        'date_recolte',
        'qualite',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function culture()
    {
        return $this->belongsTo(Culture::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'type_id',
        'titre',
        'contenu',
        'fichier',
        'generated_at',
        'ai_prompt',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
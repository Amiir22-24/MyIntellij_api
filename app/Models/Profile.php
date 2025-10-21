<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'address',
        'farm_name',
        'bio',
        'avatar_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
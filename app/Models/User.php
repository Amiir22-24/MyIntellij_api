<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'api_token',
        'email_verified_at',
    ];

    protected $hidden = ['password'];

    // 🔗 Relations
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function cultures()
    {
        return $this->hasMany(Culture::class);
    }

    public function recoltes()
    {
        return $this->hasMany(Recolte::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function rapports()
    {
        return $this->hasMany(Rapport::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function meteos()
    {
        return $this->hasMany(Meteo::class);
    }
}
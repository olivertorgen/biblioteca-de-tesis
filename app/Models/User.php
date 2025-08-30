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
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relación: Un usuario puede tener muchas tesis publicadas.
     */
    public function theses()
    {
        return $this->hasMany(Thesis::class);
    }

    /**
     * Relación: Un usuario puede tener muchas tesis favoritas.
     */
    public function favorites()
    {
        return $this->belongsToMany(Thesis::class, 'favorites', 'user_id', 'thesis_id');
    }
}
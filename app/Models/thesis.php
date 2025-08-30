<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thesis extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'keywords',
        'publication_year',
        'file_path',
        'cover_image_path',
        'user_id', // Agregamos user_id para la relación
    ];

    /**
     * Relación: Una tesis pertenece a un usuario (el tesista).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Una tesis puede ser favorita de muchos usuarios.
     */
    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites', 'thesis_id', 'user_id');
    }
}
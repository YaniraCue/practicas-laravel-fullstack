<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'body',
        'date',
        'user_id', // Añadido user_id para asignar el artículo al usuario
    ];
    // Relación: un artículo pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
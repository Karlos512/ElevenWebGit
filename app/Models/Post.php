<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $table = 'post';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'slug',
        'titulo',
        'resumen',
        'articulo',
        'portada',
        'ilustracion1',
        'ilustracion2',
        'tipo',
        'idioma',
    ];

    public function versiones()
    {
        // Busca otros registros con el mismo slug pero diferente ID
        // return $this->hasMany(Post::class, 'slug', 'slug')->where('id', '!=', $this->id);
        return $this->hasMany(Post::class, 'slug', 'slug');
    }


    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
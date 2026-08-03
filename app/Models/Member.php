<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;
    protected $table = 'member';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'nombre',
        'materno',
        'paterno',
        'foto',
        'departamento',
        'cargo',
        'lugar',
    ];



    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
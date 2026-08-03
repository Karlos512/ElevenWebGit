<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactEmails extends Model
{
    use HasFactory;
    protected $table = 'ContactEmails';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id',
        'cliente',
        'email',
        'ip',
    ];



    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
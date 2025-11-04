<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Confirma el nombre de la tabla
    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'precio',
        'stock',
    ];
}




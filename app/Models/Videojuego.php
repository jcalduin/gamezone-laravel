<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Importamos el trait para soft deletes

class Videojuego extends Model
{
    use HasFactory, SoftDeletes; // Usamos el trait para habilitar soft deletes

    //Solo permitimos guardar datos en estas columnas (asi evitamos que metan el id por ejemplo)
    protected $fillable = [
        'titulo',
        'desarrolladora',
        'anio',
        'genero',
        'precio',
        'completado'
    ];

}

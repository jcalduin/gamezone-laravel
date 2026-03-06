<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Videojuego;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        // creamos el primer juego
        Videojuego::create([
            'titulo' => 'The Legend of Zelda: Breath of the Wild',
            'desarrolladora' => 'Nintendo',
            'anio' => 2017,
            'genero' => 'Aventura',
            'precio' => 59.99,
            'completado' => true
        ]);

        // creamos el segundo juego
        Videojuego::create([
            'titulo' => 'God of War',
            'desarrolladora' => 'Santa Monica Studio',
            'anio' => 2018,
            'genero' => 'Acción',
            'precio' => 49.99,
            'completado' => false
        ]);

        
    }
}

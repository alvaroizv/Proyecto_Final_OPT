<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ZonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Con firstOrCreate creamos la region si no existe
        $region = \App\Models\Region::firstOrCreate([
            'nombre' => 'Tierras Intermedias'
        ], [
            'poblacion' => 5000,
            'dificultad' => 'dificil',
        ]);

        //Con create creamos la primera zona
        \App\Models\Zona::create([
            'nombre' => 'Zona de Pruebas',
            'descripcion' => 'Una región vasta y verde, hogar de muchos caballeros caídos y secretos antiguos.',
            'tamanyo' => 'Gigante',
            'region_id' => $region->id,
        ]);

        //Igual para la segunda
        \App\Models\Zona::create([
            'nombre' => 'Castillo de Velo Tormentoso',
            'descripcion' => 'Una fortaleza oscura y retorcida que se alza sobre los acantilados de Necrolimbo.',
            'tamanyo' => 'Mediana',
            'region_id' => $region->id,
        ]);
    }
}

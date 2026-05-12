<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MuestreosPruebaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Esto insertará 10 muestras y el Observer calculará todo al instante
        for ($i = 0; $i < 10; $i++) {
            \App\Models\PlotElement::create([
                'Plot_id' => 1, // ID de una parcela real
                'Element_id' => rand(1, 5),
                'Review_id' => 1,
                'Observed_value' => rand(1, 4) + (rand(0, 99) / 100),
            ]);
        }
    }ph
}

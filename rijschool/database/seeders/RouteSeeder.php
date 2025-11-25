<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Route;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        $routes = [
            [
                'name' => 'Spijkenisse Centrumroute',
                'city' => 'Spijkenisse',
                'description' => 'Een route door het centrum van Spijkenisse met veel kruispunten, voetgangers en parkeersituaties. Perfect voor examenvoorbereiding.',
                'difficulty' => 'Gemiddeld',
            ],
            [
                'name' => 'Hekelingen Dorpsroute',
                'city' => 'Hekelingen',
                'description' => 'Een rustige dorpsroute met smalle wegen en voorrangsregels. Goed om voertuigbeheersing te oefenen.',
                'difficulty' => 'Makkelijk',
            ],
            [
                'name' => 'Oude Maas Rivierroute',
                'city' => 'Spijkenisse',
                'description' => 'Route langs de Oude Maas met veel bochten, bruggen en wisselende snelheidslimieten. Focus op verkeersinzicht.',
                'difficulty' => 'Moeilijk',
            ],
            [
                'name' => 'Botlek Industrieterrein',
                'city' => 'Botlek Rotterdam',
                'description' => 'Drukke route met vrachtverkeer en bijzondere voorrangssituaties. Aanrader voor gevorderde leerlingen.',
                'difficulty' => 'Moeilijk',
            ],
            [
                'name' => 'Hoogvliet Stadsrandroute',
                'city' => 'Hoogvliet',
                'description' => 'Afwisselende route door woonwijken en stadsrand, met veel rotondes en zebrapaden.',
                'difficulty' => 'Gemiddeld',
            ],
        ];

        foreach ($routes as $route) {
            Route::create($route);
        }
    }
}

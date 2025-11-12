<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LessonPackage;

class LessonPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Beginner Pakket',
                'description' => 'Ideaal voor beginners die de basis van autorijden willen leren.',
                'price' => 250.00,
                'level' => 'Beginner',
                'is_popular' => true,
            ],
            [
                'name' => 'Gevorderde Pakket',
                'description' => 'Voor bestuurders die hun vaardigheden willen verbeteren.',
                'price' => 400.00,
                'level' => 'Gevorderd',
                'is_popular' => false,
            ],
            [
                'name' => 'Spoedcursus',
                'description' => 'Versnelde lessen voor snelle leerlingen.',
                'price' => 600.00,
                'level' => 'Alle niveaus',
                'is_popular' => true,
            ],
            [
                'name' => 'Eco Rijles Pakket',
                'description' => 'Leer efficiënt rijden en brandstof besparen.',
                'price' => 300.00,
                'level' => 'Beginner / Gevorderd',
                'is_popular' => false,
            ],
            [
                'name' => 'Theorie + Praktijk Pakket',
                'description' => 'Combinatie van theorie en praktijklessen voor een compleet pakket.',
                'price' => 500.00,
                'level' => 'Alle niveaus',
                'is_popular' => true,
            ],
        ];

        foreach ($packages as $package) {
            LessonPackage::create($package);
        }
    }
}

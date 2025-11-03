<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Rijlessen Pakket A',
                'description' => 'Basispakket met praktijk- en theorielessen.',
                'price' => 199.00,
                'icon' => null,
            ],
            [
                'name' => 'Intensief Cursus',
                'description' => 'Concentreerde cursus over 2 weken voor snelle voorbereiding.',
                'price' => 899.00,
                'icon' => null,
            ],
            [
                'name' => 'Tussentijdse toets begeleiding',
                'description' => 'Specifieke training voor tussentijdse toets.',
                'price' => 79.00,
                'icon' => null,
            ],
            [
                'name' => 'Opfrisles senioren',
                'description' => 'Rustige, persoonlijke opfriscursus voor ervaren bestuurders.',
                'price' => 49.00,
                'icon' => null,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}

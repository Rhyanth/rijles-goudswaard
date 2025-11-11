<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LespakketFactory extends Factory
{
    public function definition(): array
    {
        $niveaus = ['Beginner', 'Gevorderd', 'Expert'];
        $namen = [
            'Beginner Cursus',
            'Gevorderden Training',
            'Masterclass Expert',
        ];

        return [
            'naam' => $this->faker->randomElement($namen),
            'prijs' => $this->faker->randomFloat(2, 49, 249),
            'inhoud' => implode(', ', $this->faker->sentences(3)),
            'duur' => $this->faker->numberBetween(2, 8) . ' weken',
            'niveau' => $this->faker->randomElement($niveaus),
            'afbeelding_url' => '/images/' . strtolower($this->faker->word()) . '.jpg',
        ];
    }
}

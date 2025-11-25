<?php

namespace Database\Factories;

use App\Models\Route;
use Illuminate\Database\Eloquent\Factories\Factory;

class RouteFactory extends Factory
{
    protected $model = Route::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'city' => $this->faker->city(),
            'description' => $this->faker->paragraph(),
            'difficulty' => $this->faker->randomElement(['Makkelijk','Gemiddeld','Moeilijk']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }}

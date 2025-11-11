<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Vergeet dit niet voor DB::table()

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        // Voeg hier 5 voorbeeldrecords toe
        DB::table('services')->insert([
            [
                'name' => 'Rijles Basis',
                'description' => 'Introductie tot autorijden.',
                'price' => 35.00,
                'icon' => 'fas fa-car',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rijles Gevorderd',
                'description' => 'Voor wie al kan rijden maar extra oefening wil.',
                'price' => 40.00,
                'icon' => 'fas fa-road',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Theorieles',
                'description' => 'Voorbereiding op het theorie-examen.',
                'price' => 25.00,
                'icon' => 'fas fa-book',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Spoedcursus',
                'description' => 'Versnelde rijopleiding in korte tijd.',
                'price' => 60.00,
                'icon' => 'fas fa-bolt',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Examengarantie',
                'description' => 'Extra lessen tot je slaagt voor je examen.',
                'price' => 50.00,
                'icon' => 'fas fa-check',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

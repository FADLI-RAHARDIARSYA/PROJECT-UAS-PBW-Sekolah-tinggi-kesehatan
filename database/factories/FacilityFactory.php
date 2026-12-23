<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'category' => fake()->randomElement(['Laboratorium Klinik', 'Sarana Akademik']),
            'icon' => fake()->randomElement(['biotech', 'science', 'menu_book', 'campaign']),
            'description' => fake()->paragraph(2),
            'image' => 'images/fasilitas_lab.jpg',
        ];
    }
}

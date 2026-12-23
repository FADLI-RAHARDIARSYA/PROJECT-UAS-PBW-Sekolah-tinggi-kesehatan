<?php

namespace Database\Factories;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PracticeSite>
 */
class PracticeSiteFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'study_program_id' => StudyProgram::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'type' => fake()->randomElement(['Rumah Sakit Pendidikan Tipe B', 'Puskesmas Rawat Inap', 'Klinik Pratama']),
            'address' => fake()->streetAddress(),
            'city' => fake()->randomElement(['Banjarmasin', 'Martapura', 'Kabupaten Banjar']),
            'contact' => fake()->numerify('(0511) #######'),
            'capacity' => fake()->numberBetween(10, 45),
            'description' => fake()->paragraph(2),
            'image' => 'images/lahan_rsud.jpg',
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

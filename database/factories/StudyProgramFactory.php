<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Program '.fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'degree' => fake()->randomElement(['S.Kep', 'Ns.', 'A.Md.Keb', 'S.Farm']),
            'accreditation' => fake()->randomElement(['Akreditasi Unggul', 'Akreditasi Baik Sekali']),
            'duration' => fake()->randomElement(['2 Semester', '6 Semester', '8 Semester']),
            'icon' => fake()->randomElement(['medical_services', 'stethoscope', 'child_care', 'medication']),
            'description' => fake()->paragraph(2),
        ];
    }
}

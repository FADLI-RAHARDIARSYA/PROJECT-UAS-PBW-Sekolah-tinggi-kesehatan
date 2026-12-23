<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            HeroSlideSeeder::class,
            PageSeeder::class,
            PostSeeder::class,
            PracticeSiteSeeder::class,
        ]);
    }
}

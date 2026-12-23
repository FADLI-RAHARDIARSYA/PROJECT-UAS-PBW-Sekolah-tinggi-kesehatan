<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(6), '.');
        $type = fake()->randomElement([Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN]);

        return [
            'user_id' => User::factory(),
            'type' => $type,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'category' => $type === Post::TYPE_BERITA
                ? fake()->randomElement(['Akademik', 'Klinik & Kemitraan', 'Kemahasiswaan', 'Penelitian'])
                : null,
            'excerpt' => fake()->sentence(12),
            'body' => fake()->paragraphs(3, true),
            'image' => 'images/berita_seminar.jpg',
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_BERITA,
            'category' => fake()->randomElement(['Akademik', 'Klinik & Kemitraan', 'Kemahasiswaan', 'Penelitian']),
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_PENGUMUMAN,
            'category' => null,
        ]);
    }
}

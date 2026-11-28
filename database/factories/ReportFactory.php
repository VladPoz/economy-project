<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->optional()->sentence(12),
            'category' => fake()->randomElement(Report::CATEGORIES),
            'currency' => fake()->randomElement(Report::CURRENCIES),
            'period_start' => $start,
            'period_end' => (clone $start)->modify('+3 months'),
            'status' => 'draft',
            'is_public' => false,
            'share_token' => (string) Str::uuid(),
            'settings' => ['show_chart' => true, 'decimals' => 2],
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => 'published',
            'is_public' => true,
            'published_at' => now(),
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Like;
use App\Models\Report;
use App\Models\ReportCell;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $service = app(ReportService::class);

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@finreports.kz',
            'password' => 'admin_password_finreports',
            'is_admin' => true,
            'locale' => 'kk',
            'company' => 'FinReports',
            'bio' => 'Платформа FinReports.',
        ]);

        $users = collect([
            ['name' => 'Данияр Смағұлов', 'email' => 'demo@finreports.kz', 'company' => 'Alatau Capital', 'locale' => 'kk'],
            ['name' => 'Аида Жұмабаева', 'email' => 'aida@finreports.kz', 'company' => 'Qazaq Finance', 'locale' => 'kk'],
            ['name' => 'Дмитрий Волков', 'email' => 'dmitry@finreports.kz', 'company' => 'Steppe Holding', 'locale' => 'ru'],
            ['name' => 'Елена Ким', 'email' => 'elena@finreports.kz', 'company' => 'Nomad Ventures', 'locale' => 'ru'],
        ])->map(fn (array $attributes) => User::factory()->create($attributes + [
            'password' => 'password',
            'bio' => 'Қаржылық талдаушы.',
        ]));

        $templates = ['profit_loss', 'balance', 'cash_flow', 'budget', 'forecast'];
        $reports = collect();

        foreach ($users as $userIndex => $user) {
            foreach ($templates as $templateIndex => $key) {
                if (($userIndex + $templateIndex) % 4 === 3) {
                    continue;
                }

                $report = $service->createFromTemplate($user, $key);

                if (! $report) {
                    continue;
                }

                $this->fillData($report);
                $service->recalculate($report);

                $reports->push($report);
            }
        }

        $published = $reports->shuffle()->take(9);

        foreach ($published as $index => $report) {
            $service->publish($report);

            $report->forceFill([
                'views_count' => fake()->numberBetween(12, 420),
                'created_at' => now()->subDays(fake()->numberBetween(1, 120)),
            ])->saveQuietly();

            $likers = $users->merge([$admin])->reject(fn (User $user) => $user->id === $report->user_id)
                ->shuffle()
                ->take(fake()->numberBetween(0, 4));

            foreach ($likers as $liker) {
                Like::firstOrCreate([
                    'user_id' => $liker->id,
                    'report_id' => $report->id,
                ]);
            }

            $report->forceFill([
                'likes_count' => $report->likes()->count(),
                'imports_count' => fake()->numberBetween(0, 18),
            ]);

            $report->recalculatePopularity();
            $report->saveQuietly();
        }

        $reasons = Complaint::REASONS;

        $published->take(4)->each(function (Report $report, int $index) use ($users, $reasons) {
            $reporter = $users->first(fn (User $user) => $user->id !== $report->user_id);

            if (! $reporter) {
                return;
            }

            Complaint::firstOrCreate(
                ['user_id' => $reporter->id, 'report_id' => $report->id],
                [
                    'reason' => $reasons[$index % count($reasons)],
                    'comment' => $index === 0 ? 'Деректер ескірген, тексеруді сұраймын.' : null,
                    'status' => $index === 3 ? 'resolved' : 'pending',
                ]
            );
        });

        // Один личный черновик для демо-пользователя.
        $draft = $service->createFromTemplate($users->first(), 'profit_loss');
        $this->fillData($draft);
        $service->recalculate($draft);
    }

    private function fillData(Report $report): void
    {
        $report->load(['columns', 'rows.cells']);

        foreach ($report->rows as $row) {
            if (! in_array($row->row_type, ['data', 'total'], true)) {
                continue;
            }

            if ($row->row_type === 'total') {
                continue;
            }

            foreach ($report->columns as $columnIndex => $column) {
                if ($row->value_format === 'percent') {
                    $value = fake()->numberBetween(3, 9);
                } else {
                    $base = fake()->numberBetween(400, 4800) * 1000;
                    $value = (int) round($base * (1 + $columnIndex * 0.08));
                }

                $cell = $row->cells->firstWhere('report_column_id', $column->id);

                if ($cell) {
                    $cell->forceFill(['raw_value' => (string) $value])->saveQuietly();
                } else {
                    ReportCell::create([
                        'report_row_id' => $row->id,
                        'report_column_id' => $column->id,
                        'raw_value' => (string) $value,
                    ]);
                }
            }
        }
    }
}

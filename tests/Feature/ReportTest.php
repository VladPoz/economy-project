<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private function makeReport(User $user, string $template = 'profit_loss'): Report
    {
        return app(ReportService::class)->createFromTemplate($user, $template);
    }

    public function test_guest_is_redirected_from_reports(): void
    {
        $this->get('/reports')->assertRedirect(route('login'));
    }

    public function test_user_can_create_a_report(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/reports', [
            'title' => 'Бюджет 2026',
            'description' => 'Жылдық бюджет',
            'category' => 'budget',
            'currency' => 'KZT',
            'period_start' => '2026-01-01',
            'period_end' => '2026-12-31',
        ]);

        $report = Report::first();

        $this->assertNotNull($report);
        $response->assertRedirect(route('reports.edit', $report));
        $this->assertSame($user->id, $report->user_id);
        $this->assertSame('draft', $report->status);
    }

    public function test_user_sees_only_own_reports_in_index(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->makeReport($user)->update(['title' => 'Мой отчёт']);
        $this->makeReport($other)->update(['title' => 'Чужой отчёт']);

        $this->actingAs($user)
            ->get('/reports')
            ->assertOk()
            ->assertSee('Мой отчёт')
            ->assertDontSee('Чужой отчёт');
    }

    public function test_user_cannot_view_another_users_draft(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $report = $this->makeReport($owner);

        $this->actingAs($intruder)
            ->get(route('reports.show', $report))
            ->assertForbidden();
    }

    public function test_owner_can_view_report(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($owner)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee($report->title);
    }

    public function test_user_cannot_update_another_users_report(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($intruder)
            ->put(route('reports.update', $report), [
                'title' => 'Взлом',
                'category' => 'other',
                'currency' => 'KZT',
            ])
            ->assertForbidden();
    }

    public function test_owner_can_update_report_metadata(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($owner)
            ->put(route('reports.update', $report), [
                'title' => 'Обновлённый отчёт',
                'category' => 'forecast',
                'currency' => 'USD',
            ])
            ->assertRedirect(route('reports.edit', $report));

        $this->assertDatabaseHas('reports', [
            'id' => $report->id,
            'title' => 'Обновлённый отчёт',
            'currency' => 'USD',
        ]);
    }

    public function test_structure_save_recalculates_formulas(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner);

        $response = $this->actingAs($owner)->putJson(route('reports.structure', $report), [
            'columns' => [['label' => 'Q1'], ['label' => 'Q2']],
            'rows' => [
                [
                    'label' => 'Выручка',
                    'row_type' => 'data',
                    'value_format' => 'currency',
                    'cells' => ['0' => '100', '1' => '200'],
                ],
                [
                    'label' => 'Итого',
                    'row_type' => 'total',
                    'value_format' => 'currency',
                    'cells' => ['0' => '=A1*2', '1' => '=B1+50'],
                ],
            ],
            'settings' => ['show_chart' => true, 'decimals' => 2],
        ]);

        $response->assertOk();
        $this->assertSame(200, $response->json('structure.rows.1.cells.0.value'));
        $this->assertSame(250, $response->json('structure.rows.1.cells.1.value'));
    }

    public function test_structure_save_rejects_empty_rows(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($owner)->putJson(route('reports.structure', $report), [
            'columns' => [['label' => 'Q1']],
            'rows' => [],
        ])->assertStatus(422);
    }

    public function test_owner_can_publish_and_unpublish(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($owner)->post(route('reports.publish', $report))->assertRedirect();

        $report->refresh();
        $this->assertTrue($report->is_public);
        $this->assertSame('published', $report->status);
        $this->assertNotNull($report->published_at);

        $this->actingAs($owner)->post(route('reports.unpublish', $report))->assertRedirect();

        $report->refresh();
        $this->assertFalse($report->is_public);
        $this->assertSame('draft', $report->status);
    }

    public function test_owner_can_duplicate_report(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($owner)
            ->post(route('reports.duplicate', $report))
            ->assertRedirect();

        $this->assertSame(2, Report::where('user_id', $owner->id)->count());
        $this->assertDatabaseHas('reports', [
            'user_id' => $owner->id,
            'source_report_id' => $report->id,
            'status' => 'draft',
        ]);
    }

    public function test_owner_can_delete_report(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner);

        $this->actingAs($owner)
            ->delete(route('reports.destroy', $report))
            ->assertRedirect(route('reports.index'));

        $this->assertSoftDeleted('reports', ['id' => $report->id]);
    }

    public function test_report_can_be_created_from_template(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('templates.create', 'balance'))
            ->assertRedirect();

        $report = Report::first();

        $this->assertNotNull($report);
        $this->assertSame('balance', $report->category);
        $this->assertGreaterThan(0, $report->rows()->count());
        $this->assertGreaterThan(0, $report->columns()->count());
        $this->assertTrue((bool) ($report->settings['balance_analysis'] ?? false));
    }

    public function test_owner_can_save_balance_inputs_and_see_ratios(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner, 'balance');

        $this->actingAs($owner)
            ->put(route('reports.balance-inputs', $report), [
                'non_current_assets' => 400,
                'current_assets' => 600,
                'inventories' => 150,
                'cash' => 90,
                'short_term_investments' => 30,
                'average_current_assets' => 500,
                'average_assets' => 950,
                'balance_currency' => 1000,
                'long_term_liabilities' => 250,
                'short_term_liabilities' => 200,
                'borrowed_capital' => 450,
                'equity' => 550,
                'retained_earnings' => 120,
                'revenue' => 1200,
                'profit_before_tax' => 180,
                'working_capital' => 400,
            ])
            ->assertRedirect();

        $report->refresh();

        $this->assertEqualsWithDelta(600.0, (float) $report->settings['balance_inputs']['current_assets'], 0.001);

        $this->actingAs($owner)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee(__('balance.results_title'))
            ->assertSee(__('balance.ratios.current_ratio'))
            ->assertSee(__('balance.zones.grey'));
    }

    public function test_balance_inputs_are_rejected_for_foreign_report(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $report = $this->makeReport($owner, 'balance');

        $this->actingAs($other)
            ->put(route('reports.balance-inputs', $report), ['current_assets' => 100])
            ->assertForbidden();
    }

    public function test_guest_cannot_save_balance_inputs(): void
    {
        $owner = User::factory()->create();
        $report = $this->makeReport($owner, 'balance');

        $this->put(route('reports.balance-inputs', $report), ['current_assets' => 100])
            ->assertRedirect(route('login'));
    }
}

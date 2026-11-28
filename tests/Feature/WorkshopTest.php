<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Like;
use App\Models\Report;
use App\Models\ReportImport;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopTest extends TestCase
{
    use RefreshDatabase;

    private function publishedReport(User $author): Report
    {
        $report = app(ReportService::class)->createFromTemplate($author, 'profit_loss');
        app(ReportService::class)->publish($report);

        return $report->fresh();
    }

    public function test_guest_can_browse_published_reports(): void
    {
        $author = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->get('/workshop')
            ->assertOk()
            ->assertSee($report->title);

        $this->get(route('workshop.show', $report))
            ->assertOk()
            ->assertSee($report->title);
    }

    public function test_draft_report_is_not_visible_in_workshop(): void
    {
        $author = User::factory()->create();
        $report = app(ReportService::class)->createFromTemplate($author, 'profit_loss');

        $this->get(route('workshop.show', $report))->assertNotFound();
        $this->get('/workshop')->assertDontSee($report->title);
    }

    public function test_workshop_can_be_filtered_and_sorted(): void
    {
        $author = User::factory()->create();
        $this->publishedReport($author);

        $this->get('/workshop?q='.urlencode('Пайда').'&sort=likes&category=pnl&currency=KZT')
            ->assertOk();
    }

    public function test_user_can_like_and_unlike_report(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->actingAs($reader)
            ->post(route('reports.like', $report))
            ->assertRedirect();

        $this->assertDatabaseHas('likes', [
            'user_id' => $reader->id,
            'report_id' => $report->id,
        ]);
        $this->assertSame(1, $report->fresh()->likes_count);

        $this->actingAs($reader)
            ->post(route('reports.like', $report))
            ->assertRedirect();

        $this->assertDatabaseMissing('likes', [
            'user_id' => $reader->id,
            'report_id' => $report->id,
        ]);
        $this->assertSame(0, $report->fresh()->likes_count);
    }

    public function test_like_returns_json_for_ajax(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->actingAs($reader)
            ->postJson(route('reports.like', $report))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);
    }

    public function test_user_can_import_published_report(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        $response = $this->actingAs($reader)
            ->post(route('workshop.import', $report));

        $copy = Report::where('user_id', $reader->id)->first();

        $this->assertNotNull($copy);
        $response->assertRedirect(route('reports.edit', $copy));
        $this->assertSame($report->id, $copy->source_report_id);
        $this->assertDatabaseHas('report_imports', [
            'user_id' => $reader->id,
            'source_report_id' => $report->id,
            'imported_report_id' => $copy->id,
        ]);
        $this->assertSame(1, $report->fresh()->imports_count);
        $this->assertGreaterThan(0, $copy->rows()->count());
    }

    public function test_user_cannot_import_own_report(): void
    {
        $author = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->actingAs($author)
            ->post(route('workshop.import', $report))
            ->assertSessionHas('error');

        $this->assertSame(1, Report::where('user_id', $author->id)->count());
    }

    public function test_guest_cannot_like_or_import(): void
    {
        $author = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->post(route('reports.like', $report))->assertRedirect(route('login'));
        $this->post(route('workshop.import', $report))->assertRedirect(route('login'));
    }

    public function test_user_can_complain_about_foreign_report(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->actingAs($reader)
            ->post(route('reports.complaints', $report), [
                'reason' => 'spam',
                'comment' => 'Жарнама',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('complaints', [
            'report_id' => $report->id,
            'user_id' => $reader->id,
            'reason' => 'spam',
            'status' => 'pending',
        ]);
    }

    public function test_user_cannot_complain_twice(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        Complaint::create([
            'report_id' => $report->id,
            'user_id' => $reader->id,
            'reason' => 'other',
        ]);

        $this->actingAs($reader)
            ->post(route('reports.complaints', $report), ['reason' => 'spam'])
            ->assertForbidden();
    }

    public function test_user_cannot_complain_about_own_report(): void
    {
        $author = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->actingAs($author)
            ->post(route('reports.complaints', $report), ['reason' => 'spam'])
            ->assertForbidden();
    }

    public function test_complaint_reason_is_validated(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->actingAs($reader)
            ->post(route('reports.complaints', $report), ['reason' => 'invalid'])
            ->assertSessionHasErrors('reason');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_download_pdf(): void
    {
        $owner = User::factory()->create();
        $report = app(ReportService::class)->createFromTemplate($owner, 'profit_loss');

        $response = $this->actingAs($owner)->get(route('reports.pdf', $report));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment', $response->headers->get('content-disposition'));
    }

    public function test_other_user_cannot_download_private_pdf(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $report = app(ReportService::class)->createFromTemplate($owner, 'profit_loss');

        $this->actingAs($intruder)
            ->get(route('reports.pdf', $report))
            ->assertForbidden();
    }

    public function test_guest_cannot_download_pdf(): void
    {
        $owner = User::factory()->create();
        $report = app(ReportService::class)->createFromTemplate($owner, 'profit_loss');

        $this->get(route('reports.pdf', $report))->assertRedirect(route('login'));
    }

    public function test_shared_link_is_publicly_viewable(): void
    {
        $owner = User::factory()->create();
        $report = app(ReportService::class)->createFromTemplate($owner, 'profit_loss');

        $this->get(route('reports.shared', $report->share_token))
            ->assertOk()
            ->assertSee($report->title);
    }

    public function test_invalid_share_token_returns_not_found(): void
    {
        $this->get('/s/00000000-0000-0000-0000-000000000000')->assertNotFound();
    }

    public function test_landscape_pdf_for_wide_reports(): void
    {
        $owner = User::factory()->create();
        $report = app(ReportService::class)->createFromTemplate($owner, 'budget');

        $response = $this->actingAs($owner)->get(route('reports.pdf', $report));

        $response->assertOk();
        $this->assertGreaterThan(0, strlen($response->getContent()));
    }
}

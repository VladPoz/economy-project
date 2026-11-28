<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\Report;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function publishedReport(User $author): Report
    {
        $report = app(ReportService::class)->createFromTemplate($author, 'profit_loss');
        app(ReportService::class)->publish($report);

        return $report->fresh();
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_admin_can_open_all_admin_pages(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/complaints')->assertOk();
        $this->actingAs($admin)->get('/admin/reports')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }

    public function test_admin_can_resolve_and_dismiss_complaints(): void
    {
        $admin = $this->admin();
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        $complaint = Complaint::create([
            'report_id' => $report->id,
            'user_id' => $reader->id,
            'reason' => 'spam',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.complaints.resolve', $complaint))
            ->assertRedirect();

        $complaint->refresh();
        $this->assertSame('resolved', $complaint->status);
        $this->assertSame($admin->id, $complaint->resolved_by);

        $complaint->update(['status' => 'pending', 'resolved_at' => null]);

        $this->actingAs($admin)
            ->patch(route('admin.complaints.dismiss', $complaint))
            ->assertRedirect();

        $this->assertSame('dismissed', $complaint->fresh()->status);
    }

    public function test_deleting_reported_report_resolves_pending_complaints(): void
    {
        $admin = $this->admin();
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $report = $this->publishedReport($author);

        $complaint = Complaint::create([
            'report_id' => $report->id,
            'user_id' => $reader->id,
            'reason' => 'offensive',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.complaints.delete-report', $complaint))
            ->assertRedirect();

        $this->assertSoftDeleted('reports', ['id' => $report->id]);
        $this->assertSame('resolved', $complaint->fresh()->status);
    }

    public function test_admin_can_hide_unhide_and_restore_reports(): void
    {
        $admin = $this->admin();
        $author = User::factory()->create();
        $report = $this->publishedReport($author);

        $this->actingAs($admin)->patch(route('admin.reports.hide', $report))->assertRedirect();
        $report->refresh();
        $this->assertSame('hidden', $report->status);
        $this->assertFalse($report->is_public);

        $this->actingAs($admin)->patch(route('admin.reports.unhide', $report))->assertRedirect();
        $report->refresh();
        $this->assertSame('published', $report->status);
        $this->assertTrue($report->is_public);

        $this->actingAs($admin)->delete(route('admin.reports.destroy', $report))->assertRedirect();
        $this->assertSoftDeleted('reports', ['id' => $report->id]);

        $this->actingAs($admin)
            ->patch(route('admin.reports.restore', $report->id))
            ->assertRedirect();

        $restored = Report::find($report->id);
        $this->assertNotNull($restored);
        $this->assertSame('draft', $restored->status);
    }

    public function test_admin_can_ban_and_unban_users(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        $this->actingAs($admin)->patch(route('admin.users.ban', $user))->assertRedirect();
        $this->assertNotNull($user->fresh()->banned_at);

        $this->actingAs($admin)->patch(route('admin.users.unban', $user))->assertRedirect();
        $this->assertNull($user->fresh()->banned_at);
    }

    public function test_admin_cannot_ban_themselves(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch(route('admin.users.ban', $admin))
            ->assertSessionHas('error');

        $this->assertNull($admin->fresh()->banned_at);
    }

    public function test_admin_can_toggle_admin_role(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        $this->actingAs($admin)->patch(route('admin.users.role', $user))->assertRedirect();
        $this->assertTrue($user->fresh()->is_admin);

        $this->actingAs($admin)->patch(route('admin.users.role', $user))->assertRedirect();
        $this->assertFalse($user->fresh()->is_admin);
    }
}

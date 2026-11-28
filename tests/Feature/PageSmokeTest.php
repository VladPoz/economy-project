<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('FinReports');
    }

    public function test_auth_pages_render(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();
    }

    public function test_public_pages_render(): void
    {
        $this->get('/workshop')->assertOk();
        $this->get('/templates')->assertOk();
    }

    public function test_authenticated_pages_render(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/reports')->assertOk();
        $this->actingAs($user)->get('/reports/create')->assertOk();
        $this->actingAs($user)->get('/profile')->assertOk();
    }

    public function test_unknown_page_returns_404(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound();
    }

    public function test_non_admin_gets_403_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden()
            ->assertSee(__('errors.403_title'));
    }
}

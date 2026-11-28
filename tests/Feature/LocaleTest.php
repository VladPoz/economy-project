<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_kazakh_is_the_default_locale(): void
    {
        $this->get('/')->assertOk();

        $this->assertSame('kk', app()->getLocale());
    }

    public function test_locale_can_be_switched_and_is_stored_in_cookie(): void
    {
        $response = $this->get('/locale/ru');

        $response->assertRedirect();
        $response->assertCookie('locale', 'ru');
    }

    public function test_authenticated_user_locale_is_persisted(): void
    {
        $user = User::factory()->create(['locale' => 'kk']);

        $this->actingAs($user)->get('/locale/en')->assertRedirect();

        $this->assertSame('en', $user->fresh()->locale);
    }

    public function test_unsupported_locale_returns_not_found(): void
    {
        $this->get('/locale/de')->assertNotFound();
    }

    public function test_cookie_locale_is_used_for_response(): void
    {
        $this->withCookie('locale', 'en')
            ->get('/')
            ->assertOk();

        $this->assertSame('en', app()->getLocale());
    }
}

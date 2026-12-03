<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_redirects_to_unique_link(): void
    {
        $response = $this->post('/', ['username' => 'John', 'phone_number' => '+380501234567']);

        $link = Link::sole();
        $response->assertRedirect(route('link.show', $link));
        $this->get(route('link.show', $link))->assertOk();
    }

    public function test_registration_requires_valid_data(): void
    {
        $this->post('/', ['username' => '', 'phone_number' => 'abc'])
            ->assertSessionHasErrors(['username', 'phone_number']);
    }

    public function test_link_expires_after_7_days(): void
    {
        $link = Link::issueFor(User::factory()->create());

        $this->travel(8)->days();

        $this->get(route('link.show', $link))->assertNotFound();
    }

    public function test_expired_link_cannot_be_regenerated(): void
    {
        $link = Link::issueFor(User::factory()->create());

        $this->travel(8)->days();

        $this->post(route('link.regenerate', $link))->assertNotFound();
        $this->assertSame(1, Link::count());
    }

    public function test_deactivated_link_is_not_accessible(): void
    {
        $link = Link::issueFor(User::factory()->create());

        $this->post(route('link.deactivate', $link));

        $this->get(route('link.show', $link))->assertNotFound();
    }

    public function test_regenerate_replaces_link(): void
    {
        $oldLink = Link::issueFor(User::factory()->create());

        $this->post(route('link.regenerate', $oldLink));

        $newLink = Link::latest('id')->first();
        $this->get(route('link.show', $oldLink))->assertNotFound();
        $this->get(route('link.show', $newLink))->assertOk();
    }

    public function test_history_shows_last_3_results(): void
    {
        $link = Link::issueFor(User::factory()->create());

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('link.lucky', $link));
        }

        $this->get(route('link.history', $link))
            ->assertViewHas('history', fn ($history) => $history->count() === 3);
    }
}

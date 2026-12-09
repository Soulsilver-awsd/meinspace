<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterfaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_a_meinspace_landing_not_the_laravel_welcome(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('MeInSpace')
            ->assertSee('All your links')
            ->assertSee('favicon.svg', false)
            ->assertSee(route('register'), false)
            ->assertDontSee('Laravel 13');
    }

    public function test_login_and_register_pages_support_autodetected_dark_mode(): void
    {
        foreach (['/login', '/register'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('dark:bg-neutral-950')
                ->assertSee('color-scheme', false);
        }
    }

    public function test_editor_shows_top_bar_logout_network_modal_and_sortable_list(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('elements.index'))
            ->assertOk()
            ->assertSee('MeInSpace')
            ->assertSee('Log out')
            ->assertSee('Page editor')
            ->assertSee('id="network-modal"', false)
            ->assertSee('data-type="facebook"', false)
            ->assertSee('data-type="linkedin"', false)
            ->assertSee('id="elements-list"', false);
    }

    public function test_dashboard_redirects_to_the_editor(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertRedirect(route('elements.index'));
    }

    public function test_reordering_elements_persists_positions(): void
    {
        $user = User::factory()->create();
        $a = $user->elements()->create(['type' => 'github', 'url' => 'https://github.com/a', 'position' => 0]);
        $b = $user->elements()->create(['type' => 'youtube', 'url' => 'https://youtube.com/a', 'position' => 1]);
        $c = $user->elements()->create(['type' => 'instagram', 'url' => 'https://instagram.com/a', 'position' => 2]);

        $this->actingAs($user)
            ->patchJson(route('elements.reorder'), ['ids' => [$c->id, $a->id, $b->id]])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertSame(0, $c->fresh()->position);
        $this->assertSame(1, $a->fresh()->position);
        $this->assertSame(2, $b->fresh()->position);
    }

    public function test_reordering_with_foreign_elements_is_rejected(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $mine = $user->elements()->create(['type' => 'github', 'url' => 'https://github.com/a', 'position' => 0]);
        $foreign = $other->elements()->create(['type' => 'github', 'url' => 'https://github.com/b', 'position' => 0]);

        $this->actingAs($user)
            ->patchJson(route('elements.reorder'), ['ids' => [$foreign->id, $mine->id]])
            ->assertStatus(422);

        $this->assertSame(0, $mine->fresh()->position);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_shows_only_the_owners_elements_ordered_by_position(): void
    {
        $owner = User::factory()->create(['slug' => 'paulo', 'name' => 'Paulo']);
        $other = User::factory()->create(['slug' => 'otra', 'name' => 'Otra Persona']);

        $owner->elements()->create([
            'type' => 'generic', 'title' => 'Segundo', 'url' => 'https://example.com/2', 'position' => 2,
        ]);
        $owner->elements()->create([
            'type' => 'generic', 'title' => 'Primero', 'url' => 'https://example.com/1', 'position' => 1,
        ]);
        $other->elements()->create([
            'type' => 'generic', 'title' => 'Elemento secreto', 'url' => 'https://example.com/x', 'position' => 0,
        ]);

        $this->get('/paulo')
            ->assertOk()
            ->assertSeeInOrder(['Paulo', 'Primero', 'Segundo'])
            ->assertDontSee('Elemento secreto');
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/no-existe')->assertNotFound();
    }

    public function test_click_increments_counter_and_redirects(): void
    {
        $owner = User::factory()->create();

        $element = $owner->elements()->create([
            'type' => 'github',
            'url' => 'https://github.com/meinspace',
            'position' => 0,
        ]);
        $element->forceFill(['clicks' => 3])->save();

        $this->get(route('element.click', $element))
            ->assertRedirect('https://github.com/meinspace');

        $this->assertSame(4, $element->fresh()->clicks);
    }

    public function test_registration_generates_a_slug_and_avoids_collisions_and_reserved_words(): void
    {
        User::factory()->create(['slug' => 'john']);

        $this->post(route('register'), [
            'name' => 'John',
            'email' => 'john2@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['slug' => 'john-2']);

        auth()->logout();

        $this->post(route('register'), [
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('users', ['slug' => 'admin-2']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Element;
use App\Models\User;
use App\Policies\ElementPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ElementTest extends TestCase
{
    use RefreshDatabase;

    private function createElement(User $user, array $attributes = []): Element
    {
        return $user->elements()->create(array_merge([
            'type' => 'github',
            'title' => null,
            'url' => 'https://github.com/meinspace',
            'position' => 0,
        ], $attributes));
    }

    public function test_user_cannot_update_or_delete_another_users_element(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        $element = $this->createElement($owner);

        $this->actingAs($attacker)
            ->patch(route('elements.update', $element), [
                'type' => 'github',
                'url' => 'https://github.com/hacked',
            ])
            ->assertNotFound();

        $this->actingAs($attacker)
            ->delete(route('elements.destroy', $element))
            ->assertNotFound();

        $this->assertDatabaseHas('elements', ['id' => $element->id, 'url' => 'https://github.com/meinspace']);
    }

    public function test_user_cannot_create_an_eighth_element(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 7; $i++) {
            $this->createElement($user, ['position' => $i]);
        }

        $this->actingAs($user)
            ->post(route('elements.store'), [
                'type' => 'github',
                'url' => 'https://github.com/one-more',
            ])
            ->assertSessionHasErrors('url');

        $this->assertSame(7, $user->elements()->count());
        $this->assertFalse(app(ElementPolicy::class)->create($user));
    }

    public function test_non_http_urls_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('elements.store'), [
                'type' => 'generic',
                'title' => 'Sitio',
                'url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('url');

        $this->assertSame(0, $user->elements()->count());
    }

    public function test_generic_element_requires_a_title(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('elements.store'), [
                'type' => 'generic',
                'url' => 'https://example.com',
            ])
            ->assertSessionHasErrors('title');
    }

    public function test_email_element_accepts_mailto_urls(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('elements.store'), [
                'type' => 'email',
                'url' => 'mailto:hola@meinspace.test',
            ])
            ->assertRedirect(route('elements.index'));

        $this->assertDatabaseHas('elements', ['type' => 'email', 'url' => 'mailto:hola@meinspace.test']);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('elements.index'))->assertRedirect(route('login'));
        $this->get(route('stats'))->assertRedirect(route('login'));
    }

    public function test_new_elements_are_appended_by_position(): void
    {
        $user = User::factory()->create();
        $this->createElement($user, ['position' => 5]);

        $this->actingAs($user)
            ->post(route('elements.store'), [
                'type' => 'youtube',
                'url' => 'https://youtube.com/@meinspace',
            ])
            ->assertRedirect(route('elements.index'));

        $this->assertSame(6, (int) $user->elements()->max('position'));
    }
}

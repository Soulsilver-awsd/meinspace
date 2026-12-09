<?php

namespace Tests\Feature;

use App\Models\Background;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileExtensionTest extends TestCase
{
    use RefreshDatabase;

    private function tinyPng(): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'avatar').'.png';
        file_put_contents($path, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        ));

        return new UploadedFile($path, 'avatar.png', 'image/png', null, true);
    }

    public function test_user_can_update_slug_bio_background_and_avatar_stored_in_minio_disk(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();
        $background = Background::create(['name' => 'Violeta sólido', 'path' => 'violeta-solido.jpg']);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'slug' => 'mi-nuevo-slug',
                'bio' => 'Hola, soy yo.',
                'background_id' => $background->id,
                'avatar' => $this->tinyPng(),
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('mi-nuevo-slug', $user->slug);
        $this->assertSame('Hola, soy yo.', $user->bio);
        $this->assertSame($background->id, $user->background_id);
        $this->assertNotNull($user->avatar_path);
        Storage::disk('avatars')->assertExists($user->avatar_path);
    }

    public function test_replacing_the_avatar_deletes_the_previous_object(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();
        Storage::disk('avatars')->put('users/'.$user->id.'/old.png', 'old');
        $user->forceFill(['avatar_path' => 'users/'.$user->id.'/old.png'])->save();

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $this->tinyPng(),
            ])
            ->assertRedirect(route('profile.edit'));

        Storage::disk('avatars')->assertMissing('users/'.$user->id.'/old.png');
        Storage::disk('avatars')->assertExists($user->fresh()->avatar_path);
    }

    public function test_reserved_and_invalid_slugs_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'slug' => 'admin',
            ])
            ->assertSessionHasErrors('slug');

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'slug' => 'Slug Invalido!',
            ])
            ->assertSessionHasErrors('slug');
    }

    public function test_invalid_avatar_types_are_rejected(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => UploadedFile::fake()->create('nota.txt', 1, 'text/plain'),
            ])
            ->assertSessionHasErrors('avatar');
    }

    public function test_backfill_command_generates_missing_slugs(): void
    {
        $user = User::factory()->create(['name' => 'Sin Slug']);
        $user->forceFill(['slug' => null])->save();

        $this->artisan('users:backfill-slugs')->assertSuccessful();

        $this->assertSame('sin-slug', $user->fresh()->slug);
    }
}

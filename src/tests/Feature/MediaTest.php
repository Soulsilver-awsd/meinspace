<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaTest extends TestCase
{
    public function test_public_media_is_served_through_the_app(): void
    {
        Storage::fake('avatars');
        Storage::disk('avatars')->put('users/1/avatar.jpg', 'fake-image');

        $this->get('/media/avatars/users/1/avatar.jpg')->assertOk();
    }

    public function test_unknown_disk_and_missing_object_return_404(): void
    {
        Storage::fake('avatars');

        $this->get('/media/other/users/1/avatar.jpg')->assertNotFound();
        $this->get('/media/avatars/missing.jpg')->assertNotFound();
    }

    public function test_media_is_a_reserved_slug(): void
    {
        $this->assertContains('media', config('meinspace.reserved_slugs'));
    }
}

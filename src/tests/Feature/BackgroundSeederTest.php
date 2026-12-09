<?php

namespace Tests\Feature;

use App\Models\Background;
use Database\Seeders\BackgroundSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackgroundSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_six_backgrounds_and_uploads_them_to_the_disk(): void
    {
        Storage::fake('backgrounds');

        $this->seed(BackgroundSeeder::class);

        $this->assertSame(6, Background::count());

        foreach (Background::all() as $background) {
            Storage::disk('backgrounds')->assertExists($background->path);
        }

        $this->assertTrue(Background::query()->where('name', 'Violeta sólido')->exists());
        $this->assertTrue(Background::query()->where('name', 'Patrón olas')->exists());
    }

    public function test_seeder_is_idempotent(): void
    {
        Storage::fake('backgrounds');

        $this->seed(BackgroundSeeder::class);
        $this->seed(BackgroundSeeder::class);

        $this->assertSame(6, Background::count());
    }
}

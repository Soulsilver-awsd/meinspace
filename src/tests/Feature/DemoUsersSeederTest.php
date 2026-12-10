<?php

namespace Tests\Feature;

use App\Models\Element;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoUsersSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_ten_demo_users_each_with_their_own_elements(): void
    {
        Storage::fake('backgrounds');
        Storage::fake('avatars');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(10, User::count());

        $maxElements = (int) config('meinspace.max_elements', 7);

        foreach (User::withCount('elements')->get() as $user) {
            $this->assertNotEmpty($user->slug);
            $this->assertGreaterThanOrEqual(1, $user->elements_count);
            $this->assertLessThanOrEqual($maxElements, $user->elements_count);
            $this->assertNotNull($user->background_id);
            $this->assertSame($user->slug.'.jpg', $user->avatar_path);
            Storage::disk('avatars')->assertExists($user->avatar_path);
            $this->assertTrue(Hash::check('password', $user->password));
        }

        $this->assertSame(10, User::query()->distinct()->count('slug'));
    }

    public function test_seeder_is_idempotent(): void
    {
        Storage::fake('backgrounds');
        Storage::fake('avatars');

        $this->seed(DatabaseSeeder::class);
        $total = Element::count();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(10, User::count());
        $this->assertSame($total, Element::count());
    }
}

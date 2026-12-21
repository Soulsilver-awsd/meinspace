<?php

namespace Tests\Feature;

use App\Jobs\SendWelcomeEmail;
use App\Mail\WelcomeEmail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WelcomeEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_dispatches_the_welcome_job(): void
    {
        Queue::fake();

        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard'));

        Queue::assertPushed(SendWelcomeEmail::class);
    }

    public function test_welcome_job_sends_the_welcome_email(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        (new SendWelcomeEmail($user->id))->handle();

        Mail::assertSent(WelcomeEmail::class, fn (WelcomeEmail $mail) => $mail->hasTo($user->email));
    }
}

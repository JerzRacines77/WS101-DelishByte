<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_update_accepts_an_11_digit_phone_number(): void
    {
        $user = User::create([
            'name' => 'Profile User',
            'email' => 'profile@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Profile User',
                'email' => 'profile@example.com',
                'number' => '09987654321',
            ])
            ->assertRedirect(route('profile'));

        $this->assertDatabaseHas('users', [
            'number' => '09987654321',
        ]);
    }

    public function test_profile_update_rejects_a_phone_number_over_11_characters(): void
    {
        $user = User::create([
            'name' => 'Profile User',
            'email' => 'profile@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Profile User',
                'email' => 'profile@example.com',
                'number' => '091234567890',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('number');

        $this->assertDatabaseHas('users', [
            'number' => '09123456789',
        ]);
    }
}

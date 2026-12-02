<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    public function test_registration_accepts_an_11_digit_phone_number(): void
    {
        $payload = [
            'name' => 'Eleven Digit User',
            'email' => 'eleven-digit@example.com',
            'number' => '09123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $this->post(route('register.store'), $payload)
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => 'eleven-digit@example.com',
            'number' => '09123456789',
        ]);
    }

    public function test_registration_rejects_a_phone_number_over_11_characters(): void
    {
        $payload = [
            'name' => 'Twelve Digit User',
            'email' => 'twelve-digit@example.com',
            'number' => '091234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $this->post(route('register.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('number');

        $this->assertDatabaseMissing('users', [
            'email' => 'twelve-digit@example.com',
        ]);
    }
}

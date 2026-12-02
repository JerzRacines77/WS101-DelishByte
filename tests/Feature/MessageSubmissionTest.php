<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Message;
use App\Models\MessageReply;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class MessageSubmissionTest extends TestCase
{
    public function test_replaying_customer_reply_request_creates_only_one_reply(): void
    {
        $user = User::create([
            'name' => 'Message User',
            'email' => 'message-user@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);
        $message = Message::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'number' => $user->number,
            'message' => 'Original message',
        ]);
        $payload = [
            'body' => 'Thanks for your help.',
            'submission_token' => (string) Str::uuid(),
        ];

        $this->actingAs($user)
            ->post(route('inbox.reply', $message), $payload)
            ->assertRedirect(route('inbox'));

        $this->actingAs($user)
            ->post(route('inbox.reply', $message), $payload)
            ->assertRedirect(route('inbox'));

        $this->assertSame(1, MessageReply::where('submission_token', $payload['submission_token'])->count());
    }

    public function test_replaying_admin_reply_request_creates_only_one_reply(): void
    {
        $admin = Admin::create([
            'name' => 'Message Admin',
            'password' => 'password123',
        ]);
        $message = Message::create([
            'user_id' => 1,
            'name' => 'Message User',
            'email' => 'message-user@example.com',
            'number' => '09123456789',
            'message' => 'Original message',
        ]);
        $payload = [
            'body' => 'We will look into this.',
            'submission_token' => (string) Str::uuid(),
        ];

        $this->actingAs($admin, 'admin')
            ->from(route('admin.messages'))
            ->post(route('admin.messages.reply', $message), $payload)
            ->assertRedirect(route('admin.messages'));

        $this->actingAs($admin, 'admin')
            ->from(route('admin.messages'))
            ->post(route('admin.messages.reply', $message), $payload)
            ->assertRedirect(route('admin.messages'));

        $this->assertSame(1, MessageReply::where('submission_token', $payload['submission_token'])->count());
    }

    public function test_replaying_contact_submission_creates_only_one_conversation(): void
    {
        $payload = [
            'name' => 'Guest Sender',
            'email' => 'guest@example.com',
            'number' => '09123456789',
            'message' => 'Please contact me.',
            'submission_token' => (string) Str::uuid(),
        ];

        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact'));

        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact'));

        $this->assertSame(1, Message::where('submission_token', $payload['submission_token'])->count());
    }

    public function test_same_contact_text_with_a_new_token_starts_a_new_conversation(): void
    {
        $payload = [
            'name' => 'Guest Sender',
            'email' => 'guest@example.com',
            'number' => '09123456789',
            'message' => 'Please contact me.',
            'submission_token' => (string) Str::uuid(),
        ];

        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact'));

        $firstToken = $payload['submission_token'];
        $secondToken = (string) Str::uuid();
        $payload['submission_token'] = $secondToken;

        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact'));

        $this->assertSame(
            2,
            Message::whereIn('submission_token', [$firstToken, $secondToken])->count(),
        );
    }
}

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

    public function test_authenticated_contact_submission_appends_to_the_existing_thread(): void
    {
        $user = User::create([
            'name' => 'Message User',
            'email' => 'message-user@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);
        $thread = Message::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'number' => $user->number,
            'message' => 'Original customer message.',
        ]);
        $thread->replies()->create([
            'sender' => 'admin',
            'sender_name' => 'Message Admin',
            'body' => 'We are looking into this.',
        ]);
        $payload = [
            'name' => $user->name,
            'email' => $user->email,
            'number' => $user->number,
            'message' => 'A follow-up from the contact form.',
            'submission_token' => (string) Str::uuid(),
        ];

        $this->actingAs($user)
            ->post(route('contact.store'), $payload)
            ->assertRedirect(route('inbox'));

        $this->actingAs($user)
            ->post(route('contact.store'), $payload)
            ->assertRedirect(route('inbox'));

        $this->assertSame(1, Message::where('user_id', $user->id)->count());
        $this->assertSame(
            1,
            MessageReply::where('submission_token', $payload['submission_token'])->count(),
        );
        $this->assertDatabaseHas('message_replies', [
            'message_id' => $thread->id,
            'sender' => 'user',
            'sender_name' => $user->name,
            'body' => 'A follow-up from the contact form.',
            'submission_token' => $payload['submission_token'],
        ]);

        $inbox = $this->actingAs($user)->get(route('inbox'));

        $inbox->assertOk();
        $inbox->assertSeeInOrder([
            'Original customer message.',
            'We are looking into this.',
            'A follow-up from the contact form.',
        ]);
        $this->assertSame(1, substr_count($inbox->getContent(), 'conversation with Delish Bytes'));
    }

    public function test_authenticated_contact_submission_starts_a_thread_when_none_exists(): void
    {
        $user = User::create([
            'name' => 'Message User',
            'email' => 'message-user@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);
        $payload = [
            'name' => $user->name,
            'email' => $user->email,
            'number' => $user->number,
            'message' => 'My first contact message.',
            'submission_token' => (string) Str::uuid(),
        ];

        $this->actingAs($user)
            ->post(route('contact.store'), $payload)
            ->assertRedirect(route('inbox'));

        $this->actingAs($user)
            ->post(route('contact.store'), $payload)
            ->assertRedirect(route('inbox'));

        $this->assertSame(1, Message::where('user_id', $user->id)->count());
        $this->assertSame(0, MessageReply::count());
        $this->assertDatabaseHas('messages', [
            'user_id' => $user->id,
            'message' => 'My first contact message.',
            'submission_token' => $payload['submission_token'],
        ]);
    }

    public function test_admin_inbox_groups_legacy_customer_messages_and_replies(): void
    {
        $user = User::create([
            'name' => 'Message User',
            'email' => 'message-user@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);
        $firstMessage = Message::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'number' => $user->number,
            'message' => 'First legacy message.',
        ]);
        $secondMessage = Message::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'number' => $user->number,
            'message' => 'Second legacy message.',
        ]);
        $secondMessage->replies()->create([
            'sender' => 'admin',
            'sender_name' => 'Message Admin',
            'body' => 'Reply to the second legacy message.',
        ]);
        $admin = Admin::create([
            'name' => 'Message Admin',
            'password' => 'password123',
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.messages'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'First legacy message.',
            'Second legacy message.',
            'Reply to the second legacy message.',
        ]);
        $this->assertSame(1, substr_count($response->getContent(), 'class="box message-card"'));

        $this->actingAs($admin, 'admin')
            ->from(route('admin.messages'))
            ->post(route('admin.messages.reply', $firstMessage), [
                'body' => 'Reply to the unified thread.',
                'submission_token' => (string) Str::uuid(),
            ])
            ->assertRedirect(route('admin.messages'));

        $this->assertDatabaseHas('message_replies', [
            'message_id' => $firstMessage->id,
            'sender' => 'admin',
            'body' => 'Reply to the unified thread.',
        ]);
    }
}

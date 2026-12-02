<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Message::with('replies');

        if ($search = trim($data['q'] ?? '')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('number', 'like', '%'.$search.'%');
            });
        }

        $messages = $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Show a "new" tag on conversations with something unread, then mark everything as read
        // (toBase() so this doesn't change updated_at).
        $newIds = $messages->getCollection()->where('unread_by_admin', true)->pluck('id')->all();

        Message::where('unread_by_admin', true)->toBase()->update(['unread_by_admin' => false]);

        return view('admin.messages.index', compact('messages', 'newIds') + ['q' => $search ?? '']);
    }

    public function reply(Request $request, Message $message)
    {
        // Visitors who sent a message without logging in have no account to reply to.
        if (! $message->user_id) {
            return back()->with('messages', ['this visitor was not logged in, so reply by email or phone.']);
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'submission_token' => ['required', 'uuid'],
        ], [
            'body.required' => 'please type your reply!',
            'body.max' => 'your reply is too long (max 1000 characters)!',
        ]);

        $admin = $request->user('admin');

        $submissionToken = $data['submission_token'];
        unset($data['submission_token']);
        $reply = null;

        DB::transaction(function () use ($message, $admin, $data, $submissionToken, &$reply) {
            $reply = $message->replies()->firstOrCreate(
                ['submission_token' => $submissionToken],
                [
                    'sender' => 'admin',
                    'sender_name' => $admin->name,
                    'body' => $data['body'],
                ],
            );

            if ($reply->wasRecentlyCreated) {
                $message->forceFill([
                    'unread_by_user' => true,
                    'unread_by_admin' => false,
                    'updated_at' => now(),
                ])->save();
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'reply' => [
                    'sender_name' => $reply->sender_name,
                    'body' => $reply->body,
                    'created_at' => $reply->created_at->timezone('Asia/Manila')->format('M j, g:i A'),
                ],
                'message' => 'reply sent!',
            ]);
        }

        return back()->with('messages', ['reply sent!']);
    }

    public function destroy(Message $message)
    {
        DB::transaction(function () use ($message) {
            $message->replies()->delete();
            $message->delete();
        });

        return back()->with('messages', ['conversation deleted!']);
    }
}

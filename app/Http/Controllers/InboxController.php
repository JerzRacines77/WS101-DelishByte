<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InboxController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $messages = $user->messages()
            ->with('replies')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Remember which conversations had something new, show a "new reply" tag on them,
        // then mark everything as read (toBase() so this doesn't change updated_at).
        $newIds = $messages->getCollection()->where('unread_by_user', true)->pluck('id')->all();

        Message::where('user_id', $user->id)
            ->where('unread_by_user', true)
            ->toBase()
            ->update(['unread_by_user' => false]);

        return view('inbox.index', compact('messages', 'newIds'));
    }

    public function reply(Request $request, int $message)
    {
        // Looked up through the logged-in user, so nobody can reply into someone else's conversation.
        $thread = $request->user()->messages()->findOrFail($message);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'submission_token' => ['required', 'uuid'],
        ], [
            'body.required' => 'please type your reply!',
            'body.max' => 'your reply is too long (max 1000 characters)!',
        ]);

        $submissionToken = $data['submission_token'];
        unset($data['submission_token']);
        $reply = null;

        DB::transaction(function () use ($thread, $request, $data, $submissionToken, &$reply) {
            $reply = $thread->replies()->firstOrCreate(
                ['submission_token' => $submissionToken],
                [
                    'sender' => 'user',
                    'sender_name' => $request->user()->name,
                    'body' => $data['body'],
                ],
            );

            if ($reply->wasRecentlyCreated) {
                $thread->forceFill(['unread_by_admin' => true, 'updated_at' => now()])->save();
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

        return redirect()->route('inbox')->with('messages', ['reply sent!']);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\MessageReply;
use App\Support\MessageThreads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($data['q'] ?? '');

        $customerThreads = Message::query()
            ->selectRaw('MIN(id) as thread_id, user_id, MAX(updated_at) as updated_at')
            ->where('user_id', '>', 0)
            ->when($search !== '', function ($query) use ($search) {
                $query->whereIn('user_id', Message::query()
                    ->select('user_id')
                    ->where('user_id', '>', 0)
                    ->where(function ($matchingMessages) use ($search) {
                        $matchingMessages->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%')
                            ->orWhere('number', 'like', '%'.$search.'%');
                    }));
            })
            ->groupBy('user_id');

        $guestThreads = Message::query()
            ->selectRaw('id as thread_id, user_id, updated_at')
            ->where(function ($query) {
                $query->whereNull('user_id')->orWhere('user_id', 0);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($matchingMessages) use ($search) {
                    $matchingMessages->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('number', 'like', '%'.$search.'%');
                });
            });

        $threadKeys = DB::query()
            ->fromSub($customerThreads->unionAll($guestThreads), 'message_threads')
            ->select('thread_id', 'user_id', 'updated_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('thread_id')
            ->paginate(10)
            ->withQueryString();
        $pageKeys = $threadKeys->getCollection();
        $userIds = $pageKeys
            ->filter(fn (object $thread): bool => (int) $thread->user_id > 0)
            ->pluck('user_id')
            ->values();
        $guestMessageIds = $pageKeys
            ->reject(fn (object $thread): bool => (int) $thread->user_id > 0)
            ->pluck('thread_id')
            ->values();

        $threadMessages = $userIds->isEmpty() && $guestMessageIds->isEmpty()
            ? collect()
            : Message::with('replies')
                ->where(function ($query) use ($userIds, $guestMessageIds) {
                    if ($userIds->isNotEmpty()) {
                        $query->whereIn('user_id', $userIds);
                    }

                    if ($guestMessageIds->isNotEmpty()) {
                        if ($userIds->isEmpty()) {
                            $query->whereIn('id', $guestMessageIds);
                        } else {
                            $query->orWhereIn('id', $guestMessageIds);
                        }
                    }
                })
                ->get();

        $threadsByKey = MessageThreads::group($threadMessages)->keyBy(
            static fn (array $thread): string => $thread['root']->user_id
                ? 'user:'.$thread['root']->user_id
                : 'guest:'.$thread['root']->id,
        );
        $pageThreads = $pageKeys
            ->map(static function (object $threadKey) use ($threadsByKey): ?array {
                $key = (int) $threadKey->user_id > 0
                    ? 'user:'.$threadKey->user_id
                    : 'guest:'.$threadKey->thread_id;

                return $threadsByKey->get($key);
            })
            ->filter()
            ->values();
        $messages = $threadKeys->setCollection($pageThreads);

        $newIds = $pageThreads
            ->where('has_unread_admin', true)
            ->map(fn (array $thread): int => $thread['root']->id)
            ->all();
        $pageMessageIds = $pageThreads
            ->flatMap(fn (array $thread) => $thread['messages']->pluck('id'))
            ->all();

        Message::whereIn('id', $pageMessageIds)
            ->where('unread_by_admin', true)
            ->toBase()
            ->update(['unread_by_admin' => false]);

        return view('admin.messages.index', compact('messages', 'newIds') + ['q' => $search]);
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
        DB::transaction(function () use ($message): void {
            $threadQuery = Message::query();

            if ($message->user_id) {
                $threadQuery->where('user_id', $message->user_id);
            } else {
                $threadQuery->whereKey($message->id);
            }

            $messageIds = $threadQuery->pluck('id');

            MessageReply::whereIn('message_id', $messageIds)->delete();
            Message::whereIn('id', $messageIds)->delete();
        });

        return back()->with('messages', ['conversation deleted!']);
    }
}

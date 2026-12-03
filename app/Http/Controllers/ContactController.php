<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'submission_token' => ['required', 'uuid'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'number' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'message' => ['required', 'string', 'max:500'],
        ], [
            'number.regex' => 'please enter a valid phone number!',
        ]);

        $submissionToken = $data['submission_token'];
        unset($data['submission_token']);

        $user = $request->user();

        if ($user) {
            DB::transaction(function () use ($data, $submissionToken, $user): void {
                if (Message::where('submission_token', $submissionToken)->exists()) {
                    return;
                }

                $thread = $user->messages()->orderBy('id')->first();

                if ($thread) {
                    $reply = $thread->replies()->firstOrCreate(
                        ['submission_token' => $submissionToken],
                        [
                            'sender' => 'user',
                            'sender_name' => $data['name'],
                            'body' => $data['message'],
                        ],
                    );

                    if ($reply->wasRecentlyCreated) {
                        $thread->forceFill([
                            'unread_by_admin' => true,
                            'updated_at' => now(),
                        ])->save();
                    }

                    return;
                }

                Message::firstOrCreate(
                    ['submission_token' => $submissionToken],
                    $data + [
                        'user_id' => $user->id,
                        'unread_by_admin' => true,
                    ],
                );
            });
        } else {
            Message::firstOrCreate(
                ['submission_token' => $submissionToken],
                $data + [
                    'user_id' => 0,
                    'unread_by_admin' => true,
                ],
            );
        }

        // Logged-in customers go straight to their conversation so they can see replies later.
        if ($user) {
            return redirect()->route('inbox')->with('messages', ['sent message successfully!']);
        }

        return redirect()->route('contact')->with('messages', ['sent message successfully!']);
    }
}

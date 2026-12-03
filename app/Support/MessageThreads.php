<?php

namespace App\Support;

use App\Models\Message;
use Illuminate\Support\Collection;

class MessageThreads
{
    /**
     * @return Collection<int, array{
     *     root: Message,
     *     messages: Collection<int, Message>,
     *     entries: Collection<int, array{sender: string, sender_name: string, body: string, created_at: \DateTimeInterface|null}>,
     *     has_unread_admin: bool,
     *     has_unread_user: bool,
     *     last_activity: int
     * }>
     */
    public static function group(Collection $messages): Collection
    {
        return $messages
            ->groupBy(fn (Message $message): string => $message->user_id
                ? 'user:'.$message->user_id
                : 'guest:'.$message->id)
            ->map(fn (Collection $threadMessages): array => self::build($threadMessages))
            ->sort(static function (array $left, array $right): int {
                return ($right['last_activity'] <=> $left['last_activity'])
                    ?: ($right['root']->id <=> $left['root']->id);
            })
            ->values();
    }

    /**
     * @param  Collection<int, Message>  $messages
     * @return array{
     *     root: Message,
     *     messages: Collection<int, Message>,
     *     entries: Collection<int, array{sender: string, sender_name: string, body: string, created_at: \DateTimeInterface|null}>,
     *     has_unread_admin: bool,
     *     has_unread_user: bool,
     *     last_activity: int
     * }
     */
    private static function build(Collection $messages): array
    {
        $messages = $messages->sortBy('id')->values();
        $entries = [];
        $sequence = 0;

        foreach ($messages as $message) {
            $entries[] = [
                'sender' => 'user',
                'sender_name' => $message->name,
                'body' => $message->message,
                'created_at' => $message->created_at,
                'sequence' => $sequence++,
            ];

            foreach ($message->replies as $reply) {
                $entries[] = [
                    'sender' => $reply->sender,
                    'sender_name' => $reply->sender_name,
                    'body' => $reply->body,
                    'created_at' => $reply->created_at,
                    'sequence' => $sequence++,
                ];
            }
        }

        usort($entries, static function (array $left, array $right): int {
            if ($left['created_at'] === null && $right['created_at'] !== null) {
                return -1;
            }

            if ($right['created_at'] === null && $left['created_at'] !== null) {
                return 1;
            }

            return ($left['created_at'] <=> $right['created_at'])
                ?: ($left['sequence'] <=> $right['sequence']);
        });

        $lastActivity = 0;
        foreach ($entries as &$entry) {
            $lastActivity = max($lastActivity, $entry['created_at']?->getTimestamp() ?? 0);
            unset($entry['sequence']);
        }
        unset($entry);

        return [
            'root' => $messages->first(),
            'messages' => $messages,
            'entries' => collect($entries),
            'has_unread_admin' => $messages->contains(
                fn (Message $message): bool => $message->unread_by_admin,
            ),
            'has_unread_user' => $messages->contains(
                fn (Message $message): bool => $message->unread_by_user,
            ),
            'last_activity' => $lastActivity,
        ];
    }
}

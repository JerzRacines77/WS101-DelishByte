@extends('layouts.admin')

@section('title', 'Messages')

@section('content')

    <section class="messages">

        <h1 class="heading">messages</h1>

        <div class="message-search-wrap">
            <form method="get" action="{{ route('admin.messages') }}">
                <label for="message-user-search" class="message-search-label">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input id="message-user-search" name="q" type="search" value="{{ $q }}" aria-label="Search users by name, email, or number" placeholder="Search users by name, email, or number..." autocomplete="off">
                </label>
            </form>
            @if ($q !== '')
                <p class="message-search-empty">Showing results for "{{ $q }}"</p>
            @endif
        </div>

        <div class="box-container message-list">
            @forelse ($messages as $message)
                <details class="box message-card" data-search="{{ strtolower($message->name . ' ' . $message->email . ' ' . $message->number) }}" @if (in_array($message->id, $newIds, true)) open @endif>
                    <summary class="message-summary">
                        <span class="message-user-info">
                            <span class="message-name">{{ $message->name }}</span>
                            <span class="message-meta">#{{ $message->id }} · {{ $message->user_id ? 'customer account' : 'guest visitor' }}</span>
                        </span>
                        <span class="message-summary-right">
                            @if (in_array($message->id, $newIds, true))
                                <span class="new-tag">new</span>
                            @endif
                            <span class="message-chevron fas fa-chevron-down" aria-hidden="true"></span>
                        </span>
                    </summary>

                    <div class="message-content">
                        <div class="customer-details">
                            <p>name : <span>{{ $message->name }}</span></p>
                            <p>number : <span>{{ $message->number }}</span></p>
                            <p>email : <span>{{ $message->email }}</span></p>
                        </div>

                        <div class="thread">
                            <div class="bubble theirs">
                                <div class="bubble-meta">{{ $message->name }}{{ $message->created_at ? ' · ' . $message->created_at->timezone('Asia/Manila')->format('M j, g:i A') : '' }}</div>
                                <div class="bubble-text">{{ $message->message }}</div>
                            </div>

                            @foreach ($message->replies as $reply)
                                <div class="bubble {{ $reply->sender === 'admin' ? 'mine' : 'theirs' }}">
                                    <div class="bubble-meta">
                                        {{ $reply->sender === 'admin' ? $reply->sender_name . ' (admin)' : $reply->sender_name }}
                                        @if ($reply->created_at) · {{ $reply->created_at->timezone('Asia/Manila')->format('M j, g:i A') }}@endif
                                    </div>
                                    <div class="bubble-text">{{ $reply->body }}</div>
                                </div>
                            @endforeach
                        </div>

                        @if ($message->user_id)
                            <form action="{{ route('admin.messages.reply', $message->id) }}" method="post" class="reply-form">
                                @csrf
                                <input type="hidden" name="submission_token" value="{{ (string) Illuminate\Support\Str::uuid() }}">
                                <label class="sr-only" for="admin-reply-{{ $message->id }}">Reply to {{ $message->name }}</label>
                                <textarea id="admin-reply-{{ $message->id }}" name="body" maxlength="1000" required placeholder="write a reply..."></textarea>
                                <input type="submit" value="send reply" class="btn">
                            </form>
                        @else
                            <p class="guest-note">This visitor was not logged in, so there is no account to reply to. Contact them by email or phone.</p>
                        @endif

                        <button type="submit" form="delete-message-{{ $message->id }}" class="delete-btn" data-confirm="Delete this whole conversation?">delete</button>
                        <form id="delete-message-{{ $message->id }}" action="{{ route('admin.messages.destroy', $message->id) }}" method="post" style="display:none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </details>
            @empty
                <p class="empty">you have no messages</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $messages])

    </section>

@endsection

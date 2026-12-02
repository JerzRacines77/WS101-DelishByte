@extends('layouts.app')

@section('title', 'Messages')

@section('content')

    <div class="heading">
        <h3>messages</h3>
        <p><a href="{{ route('home') }}">home</a> <span> / messages</span></p>
    </div>

    <section class="inbox">

        <h1 class="title">your conversations</h1>

        <div class="box-container">
            @forelse ($messages as $message)
                <div class="box">
                    <div class="thread-head">
                        <span>conversation with Delish Bytes</span>
                        @if (in_array($message->id, $newIds, true))
                            <span class="new-tag">new reply</span>
                        @endif
                    </div>

                    <div class="thread">
                        <div class="bubble mine">
                            <div class="bubble-meta">you{{ $message->created_at ? ' · ' . $message->created_at->timezone('Asia/Manila')->format('M j, g:i A') : '' }}</div>
                            <div class="bubble-text">{{ $message->message }}</div>
                        </div>

                        @foreach ($message->replies as $reply)
                            <div class="bubble {{ $reply->sender === 'user' ? 'mine' : 'theirs' }}">
                                <div class="bubble-meta">
                                    {{ $reply->sender === 'user' ? 'you' : 'Delish Bytes' }}
                                    @if ($reply->created_at) · {{ $reply->created_at->timezone('Asia/Manila')->format('M j, g:i A') }}@endif
                                </div>
                                <div class="bubble-text">{{ $reply->body }}</div>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('inbox.reply', $message->id) }}" method="post" class="reply-form">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ (string) Illuminate\Support\Str::uuid() }}">
                        <label class="sr-only" for="customer-reply-{{ $message->id }}">Reply to this conversation</label>
                        <textarea id="customer-reply-{{ $message->id }}" name="body" maxlength="1000" required placeholder="write a reply..."></textarea>
                        <button type="submit" class="btn">send reply</button>
                    </form>
                </div>
            @empty
                <p class="empty">you have no messages yet!</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $messages])

        <div class="more-btn">
            <a href="{{ route('contact') }}" class="btn">send a new message</a>
        </div>

    </section>

@endsection

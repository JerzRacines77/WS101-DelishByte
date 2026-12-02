@foreach ((array) session('messages', []) as $msg)
    <div class="message">
        <span>{{ $msg }}</span>
        <button type="button" class="message-close" aria-label="Dismiss message"><i class="fas fa-times" aria-hidden="true"></i></button>
    </div>
@endforeach

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <div class="message">
            <span>{{ $error }}</span>
            <button type="button" class="message-close" aria-label="Dismiss message"><i class="fas fa-times" aria-hidden="true"></i></button>
        </div>
    @endforeach
@endif

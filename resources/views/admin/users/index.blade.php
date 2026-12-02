@extends('layouts.admin')

@section('title', 'Users')

@section('content')

    <section class="accounts">

        <h1 class="heading">users account</h1>

        <div class="box-container">
            @forelse ($users as $user)
                <div class="box">
                    <p> user id : <span>{{ $user->id }}</span> </p>
                    <p> username : <span>{{ $user->name }}</span> </p>
                    <button type="submit" form="delete-user-{{ $user->id }}" class="delete-btn" data-confirm="Delete this account? Their cart will be removed, but their orders stay in your records.">delete</button>
                    <form id="delete-user-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="post" style="display:none">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @empty
                <p class="empty">no accounts available</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $users])

    </section>

@endsection

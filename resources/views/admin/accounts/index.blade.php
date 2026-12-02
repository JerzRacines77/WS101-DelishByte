@extends('layouts.admin')

@section('title', 'Admins')

@section('content')

    <section class="accounts">

        <h1 class="heading">admins account</h1>

        <div class="box-container">

            <div class="box">
                <p>register new admin</p>
                <a href="{{ route('admin.accounts.create') }}" class="option-btn">register</a>
            </div>

            @forelse ($admins as $admin)
                <div class="box">
                    <p> admin id : <span>{{ $admin->id }}</span> </p>
                    <p> username : <span>{{ $admin->name }}</span> </p>
                    <div class="flex-btn">
                        @if ($admin->id === $currentId)
                            <a href="{{ route('admin.profile') }}" class="option-btn">update</a>
                        @else
                            <button type="submit" form="delete-admin-{{ $admin->id }}" class="delete-btn" data-confirm="Delete this admin account?">delete</button>
                        @endif
                    </div>
                    @if ($admin->id !== $currentId)
                        <form id="delete-admin-{{ $admin->id }}" action="{{ route('admin.accounts.destroy', $admin->id) }}" method="post" style="display:none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </div>
            @empty
                <p class="empty">no accounts available</p>
            @endforelse

        </div>

    </section>

@endsection

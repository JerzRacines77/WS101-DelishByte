@extends('layouts.admin')

@section('title', 'Hidden Products')

@section('content')

    <section class="show-products">

        <h1 class="heading">hidden products</h1>

        <div class="box-container">
            @forelse ($products as $product)
                <div class="box">
                    <img src="{{ asset('uploaded_img/'.$product->image) }}" alt="">
                    <div class="flex">
                        <div class="price"><span>₱</span>{{ $product->price }}<span>/-</span></div>
                        <div class="category">{{ $product->category }}</div>
                    </div>
                    <div class="name">{{ $product->name }}</div>
                    <p style="font-size: 1.4rem; color: var(--light-color); margin-bottom: 1rem;">
                        hidden since {{ $product->hidden_at->timezone('Asia/Manila')->format('Y-m-d') }}
                    </p>
                    <div class="flex-btn">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="option-btn">update</a>
                        <button type="submit" form="unhide-product-{{ $product->id }}" class="btn" data-confirm="Put this product back on the menu?">show</button>
                    </div>
                    <form id="unhide-product-{{ $product->id }}" action="{{ route('admin.products.unhide', $product->id) }}" method="post" style="display:none">
                        @csrf
                        @method('PATCH')
                    </form>
                </div>
            @empty
                <p class="empty">no hidden products!</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $products])

    </section>

@endsection

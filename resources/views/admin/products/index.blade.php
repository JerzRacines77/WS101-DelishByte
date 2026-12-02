@extends('layouts.admin')

@section('title', 'Products')

@section('content')

    <section class="add-products">
        <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <h3>add product</h3>

            <input type="text" placeholder="enter product name" name="name" maxlength="100"
                class="box @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name') <span class="error-hint">{{ $message }}</span> @enderror

            <input type="number" min="1" max="1000000" placeholder="enter product price" name="price"
                class="box @error('price') is-invalid @enderror" value="{{ old('price') }}">
            @error('price') <span class="error-hint">{{ $message }}</span> @enderror

            <select name="category" class="box @error('category') is-invalid @enderror">
                <option value="" disabled @selected(! old('category'))>select category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category') <span class="error-hint">{{ $message }}</span> @enderror

            <input type="file" name="image" class="box @error('image') is-invalid @enderror"
                accept="image/jpg, image/jpeg, image/png, image/webp">
            @error('image') <span class="error-hint">{{ $message }}</span> @enderror

            <input type="submit" value="add product" class="btn">
        </form>
    </section>

    <section class="show-products" style="padding-top: 0;">
        <div class="box-container">
            @forelse ($products as $product)
                <div class="box">
                    <img src="{{ asset('uploaded_img/'.$product->image) }}" alt="">
                    <div class="flex">
                        <div class="price"><span>₱</span>{{ $product->price }}<span>/-</span></div>
                        <div class="category">{{ $product->category }}</div>
                    </div>
                    <div class="name">{{ $product->name }}</div>
                    <div class="flex-btn">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="option-btn">update</a>
                        <button type="submit" form="hide-product-{{ $product->id }}" class="delete-btn" data-confirm="Hide this product? It will be removed from the menu and customers' carts. You can bring it back later.">hide</button>
                    </div>
                    <form id="hide-product-{{ $product->id }}" action="{{ route('admin.products.hide', $product->id) }}" method="post" style="display:none">
                        @csrf
                        @method('PATCH')
                    </form>
                </div>
            @empty
                <p class="empty">no products added yet!</p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $products])
    </section>

@endsection

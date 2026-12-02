@extends('layouts.admin')

@section('title', 'Update Product')

@section('content')

    <section class="update-product">

        <h1 class="heading">update product</h1>

        <form action="{{ route('admin.products.update', $product->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <img src="{{ asset('uploaded_img/'.$product->image) }}" alt="">

            <span>update name</span>
            <input type="text" placeholder="enter product name" name="name" maxlength="100"
                class="box @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}">
            @error('name') <span class="error-hint">{{ $message }}</span> @enderror

            <span>update price</span>
            <input type="number" min="1" max="1000000" placeholder="enter product price" name="price"
                class="box @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}">
            @error('price') <span class="error-hint">{{ $message }}</span> @enderror

            <span>update category</span>
            <select name="category" class="box @error('category') is-invalid @enderror">
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(old('category', $product->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category') <span class="error-hint">{{ $message }}</span> @enderror

            <span>update image <small>(leave blank to keep current)</small></span>
            <input type="file" name="image" class="box @error('image') is-invalid @enderror"
                accept="image/jpg, image/jpeg, image/png, image/webp">
            @error('image') <span class="error-hint">{{ $message }}</span> @enderror

            <div class="flex-btn">
                <input type="submit" value="update" class="btn">
                <a href="{{ route('admin.products') }}" class="option-btn">go back</a>
            </div>
        </form>

    </section>

@endsection

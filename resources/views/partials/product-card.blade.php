{{-- Only the product id and quantity are posted. Price/name/image are looked up
     on the server in step 4, so a visitor can't change the price in their browser. --}}
<form action="{{ url('/cart/add') }}" method="post" class="box">
    @csrf
    <input type="hidden" name="pid" value="{{ $product->id }}">
    <a href="{{ url('/quick-view/'.$product->id) }}" class="fas fa-eye" aria-label="View {{ $product->name }}"></a>
    <button type="submit" class="fas fa-shopping-cart" name="add_to_cart" aria-label="Add {{ $product->name }} to cart"></button>
    <img src="{{ asset('uploaded_img/'.$product->image) }}" alt="{{ $product->name }}">
    <a href="{{ url('/category/'.rawurlencode($product->category)) }}" class="cat">{{ $product->category }}</a>
    <div class="name">{{ $product->name }}</div>
    <div class="flex">
        <div class="price"><span>₱</span>{{ $product->price }}</div>
        <label class="sr-only" for="product-quantity-{{ $product->id }}">Quantity for {{ $product->name }}</label>
        <input id="product-quantity-{{ $product->id }}" type="number" name="qty" class="qty" min="1" max="99" value="1">
    </div>
</form>

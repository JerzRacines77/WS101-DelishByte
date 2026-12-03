@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

    <div class="heading">
        <h3>checkout</h3>
        <p><a href="{{ route('home') }}">home</a> <span> / checkout</span></p>
    </div>

    <section class="checkout">

        <h1 class="title">order summary</h1>

        <form id="checkout-form" action="{{ route('checkout.place') }}" method="post"
            data-has-shipping-address="{{ filled($user->address) ? 'true' : 'false' }}"
            data-has-phone-number="{{ filled($user->number) ? 'true' : 'false' }}">
            @csrf

            <div class="cart-items">
                <h3>cart items</h3>
                @foreach ($items as $item)
                    <p>
                        <span class="name">{{ $item->name }}</span>
                        <span class="price">₱{{ $item->price }} x {{ $item->quantity }}</span>
                    </p>
                @endforeach
                <p class="grand-total"><span class="name">grand total :</span><span class="price">₱{{ $total }}</span></p>
                <a href="{{ route('cart') }}" class="btn">view cart</a>
            </div>

            <div class="user-info">
                <h3>your info</h3>
                <p><i class="fas fa-user"></i><span>{{ $user->name }}</span></p>
                <p><i class="fas fa-phone"></i><span>{{ $user->number }}</span></p>
                <p><i class="fas fa-envelope"></i><span>{{ $user->email }}</span></p>
                <a href="{{ route('profile.edit') }}" class="btn">update info</a>

                <h3>delivery address</h3>
                @if (blank($user->address))
                    <p class="message" role="alert">
                        <span>Please update your shipping address before checking out.</span>
                    </p>
                @endif
                <p>
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ filled($user->address) ? $user->address : 'please enter your address' }}</span>
                </p>
                <a href="{{ route('address.edit') }}" class="btn">update address</a>

                @if (blank($user->number))
                    <p class="message" role="alert">
                        <span>Please update your phone number before checking out.</span>
                    </p>
                @endif

                <label class="sr-only" for="checkout-payment-method">Payment method</label>
                <select id="checkout-payment-method" name="method" class="box" required>
                    <option value="" disabled @selected(! old('method'))>select payment method --</option>
                    <option value="cash on delivery" @selected(old('method') === 'cash on delivery')>cash on delivery</option>
                    <option value="credit card" @selected(old('method') === 'credit card')>credit card</option>
                </select>

                <button id="place-order-button" type="submit" class="btn" style="width:100%; background:var(--red); color:var(--white);">place order</button>
            </div>

        </form>

    </section>

@endsection

@push('scripts')
    <script>
        document.getElementById('place-order-button').addEventListener('click', function (event) {
            const form = document.getElementById('checkout-form');

            if (form.dataset.hasShippingAddress !== 'true') {
                event.preventDefault();
                showSiteConfirm('Please update your shipping address before checking out.', 'Okay', 'Cancel');
                return;
            }

            if (form.dataset.hasPhoneNumber !== 'true') {
                event.preventDefault();
                showSiteConfirm('Please update your phone number before checking out.', 'Okay', 'Cancel');
            }
        });
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Update Address')

@section('content')

    <section class="form-container">
        <form action="{{ route('address.update') }}" method="post">
            @csrf
            @method('PUT')
            <h3>your address</h3>
            <label class="sr-only" for="address-blklot">Block and lot number</label>
            <input id="address-blklot" type="text" class="box" placeholder="Blk and Lot No." required maxlength="50" name="blklot" value="{{ old('blklot') }}">
            <label class="sr-only" for="address-street">Street name</label>
            <input id="address-street" type="text" class="box" placeholder="Street Name" required maxlength="50" name="street" value="{{ old('street') }}">
            <label class="sr-only" for="address-barangay">Barangay</label>
            <input id="address-barangay" type="text" class="box" placeholder="Barangay" required maxlength="50" name="barangay" value="{{ old('barangay') }}">
            <label class="sr-only" for="address-city">City name</label>
            <input id="address-city" type="text" class="box" placeholder="City name" required maxlength="50" name="city" value="{{ old('city') }}">
            <label class="sr-only" for="address-country">Country</label>
            <input id="address-country" type="text" class="box" placeholder="Country" required maxlength="50" name="country" value="{{ old('country') }}">
            <label class="sr-only" for="address-pin">PIN code</label>
            <input id="address-pin" type="number" class="box" placeholder="pin code" required min="0" max="999999" name="pin_code" value="{{ old('pin_code') }}">
            <input type="submit" value="save address" class="btn">
        </form>
    </section>

@endsection

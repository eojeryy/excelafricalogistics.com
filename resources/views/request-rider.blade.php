@extends('layouts.app')

@section('title', 'Request a Rider | Excel Logisttics')
@section('meta_title', 'Request a Rider Online | Excel Logistics')
@section('meta_description', 'Submit a delivery request online with Excel Logistics. Enter your pickup point, delivery location, and package details to get a rider assigned quickly.')

@section('content')
    <section class="hero">
        <h1>Request a Rider</h1>
        <p>Fill in package details and route information. We will assign a rider immediately after submission.</p>
    </section>

    <section class="page-card">
        <div class="rate">Flat rate: <strong>N{{ number_format($flatRate) }}</strong></div>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
                @if (session('request_reference'))
                    <br>
                    Reference: <strong>{{ session('request_reference') }}</strong>
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="errors">
                <strong>Please fix the following:</strong>
                <ul class="list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('delivery-requests.store') }}" class="grid">
            @csrf

            <div class="grid grid-2">
                <div>
                    <label for="customer_name">Customer name</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', request('customer_name')) }}" required>
                </div>

                <div>
                    <label for="customer_phone">Phone number</label>
                    <input id="customer_phone" type="text" name="customer_phone" value="{{ old('customer_phone', request('customer_phone')) }}" required>
                </div>
            </div>

            <div>
                <label for="package_description">Package description</label>
                <textarea id="package_description" name="package_description" required>{{ old('package_description') }}</textarea>
            </div>

            <div>
                <label for="pickup_location">Pickup location</label>
                <input id="pickup_location" type="text" name="pickup_location" value="{{ old('pickup_location') }}" required>
            </div>

            <div>
                <label for="delivery_location">Delivery location</label>
                <input id="delivery_location" type="text" name="delivery_location" value="{{ old('delivery_location') }}" required>
            </div>

            <button class="btn" type="submit">Submit Request</button>
        </form>
    </section>
@endsection

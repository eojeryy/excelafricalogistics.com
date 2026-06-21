<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo/excellogistics-logo1.png') }}">
    @include('partials.seo', [
        'title' => 'Home Delivery Request | Excel Logistics',
        'description' => 'Create a home delivery request with Excel Logistics for fast pickup, reliable parcel movement, and straightforward local dispatch support.',
        'canonical' => url()->current(),
        'type' => 'website',
    ])
    <style>
        :root {
            color-scheme: light;
            --bg: #f4f7fb;
            --card: #ffffff;
            --text: #14233b;
            --muted: #4a5a74;
            --brand: #0a6df2;
            --brand-dark: #0855bc;
            --success-bg: #e6f8ee;
            --success-text: #146c43;
            --error-bg: #fdeaea;
            --error-text: #9f1239;
            --border: #d7e0ee;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top right, #dce9ff, var(--bg) 40%);
            color: var(--text);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.25rem;
        }

        .card {
            width: min(720px, 100%);
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 14px 40px rgba(10, 36, 99, 0.08);
            padding: 2rem;
        }

        h1 {
            margin: 0 0 0.6rem;
            font-size: clamp(1.5rem, 3vw, 2rem);
        }

        .subtitle {
            color: var(--muted);
            margin: 0 0 1.5rem;
            line-height: 1.45;
        }

        .rate {
            background: #eaf2ff;
            color: #0c3f93;
            border: 1px solid #c7dafc;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.25rem;
            font-weight: 600;
        }

        .success,
        .errors {
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 1rem;
        }

        .success {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #b5e4cb;
        }

        .errors {
            background: var(--error-bg);
            color: var(--error-text);
            border: 1px solid #f7c7ce;
        }

        form {
            display: grid;
            gap: 1rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 0.95rem;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem;
            font: inherit;
            color: var(--text);
            background: #fff;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            outline: 2px solid #b8d2ff;
            border-color: #93b8f9;
        }

        button {
            border: 0;
            border-radius: 10px;
            padding: 0.9rem 1.2rem;
            background: var(--brand);
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        button:hover {
            background: var(--brand-dark);
        }

        @media (max-width: 700px) {
            .card {
                padding: 1.25rem;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Request a Home Delivery Rider</h1>
        <p class="subtitle">
            Fill in your package details and pickup/dropoff addresses. We will assign a rider as soon as your request is submitted.
        </p>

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
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('delivery-requests.store') }}">
            @csrf

            <div class="grid">
                <div>
                    <label for="customer_name">Customer name</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required>
                </div>

                <div>
                    <label for="customer_phone">Phone number</label>
                    <input id="customer_phone" type="text" name="customer_phone" value="{{ old('customer_phone') }}" required>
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

            <button type="submit">Request Rider</button>
        </form>
    </main>
</body>
</html>

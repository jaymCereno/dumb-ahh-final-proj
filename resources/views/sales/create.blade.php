<!DOCTYPE html>
<html>
<head>
    <title>Record Sale</title>
</head>
<body>

@include('partials.navigation')

<h1>Record Sale</h1>

@if(session('success'))
    <p style="color:green;">
        {{ session('success') }}
    </p>
@endif

@if(session('error'))
    <p style="color:red;">
        {{ session('error') }}
    </p>
@endif

<form action="/sales/create" method="POST">

    @csrf

    <p>
        <label for="sold_by">Staff:</label><br>

        <select name="sold_by" id="sold_by" required>

            <option value="">-- Select Staff --</option>

            @foreach($users as $user)

                <option
                    value="{{ $user->id }}"
                    {{ old('sold_by') == $user->id ? 'selected' : '' }}>

                    {{ $user->full_name }}

                </option>

            @endforeach

        </select>
    </p>

    <p>
        <label for="product_id">Product:</label><br>

        <select name="product_id" id="product_id" required>

            <option value="">-- Select Product --</option>

            @foreach($products as $product)

                <option
                    value="{{ $product->id }}"
                    {{ old('product_id') == $product->id ? 'selected' : '' }}>

                    {{ $product->name }}
                    - ₱{{ number_format($product->price, 2) }}
                    (Stock: {{ $product->stock_quantity }})

                </option>

            @endforeach

        </select>
    </p>

    <p>
        <label for="customer_id">Customer (Optional):</label><br>

        <select name="customer_id" id="customer_id">

            <option value="">
                -- Walk-in Customer --
            </option>

            @foreach($customers as $customer)

                <option
                    value="{{ $customer->id }}"
                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>

                    {{ $customer->full_name }}

                </option>

            @endforeach

        </select>
    </p>

    <p>
        <label for="quantity">Quantity:</label><br>

        <input
            type="number"
            name="quantity"
            id="quantity"
            min="1"
            value="{{ old('quantity', 1) }}"
            required>
    </p>

    <p>

        <button type="submit">
            Record Sale
        </button>

        <button
            type="button"
            onclick="window.location.href='/products'">

            Back to Products

        </button>

    </p>

</form>

</body>
</html>
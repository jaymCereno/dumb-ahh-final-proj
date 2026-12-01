<!DOCTYPE html>
<html>
<head>
    <title>Sales History</title>
</head>
<body>

@include('partials.navigation')

<h1>Sales History</h1>

<p>
    <a href="/sales/create">
        Record New Sale
    </a>
</p>

<table border="1" cellpadding="10">

    <tr>
        <th>Product</th>
        <th>Customer</th>
        <th>Staff</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Date</th>
    </tr>

    @foreach($sales as $sale)

    <tr>

        <td>{{ $sale->product_name }}</td>

        <td>
            {{ $sale->customer_name ?? 'Walk-in Customer' }}
        </td>

        <td>{{ $sale->staff_name }}</td>

        <td>{{ $sale->quantity }}</td>

        <td>
            ₱{{ number_format((float)$sale->total_price, 2) }}
        </td>

        <td>
            {{ \Carbon\Carbon::parse($sale->created_at)->format('M d, Y h:i A') }}
        </td>

    </tr>

    @endforeach

</table>

</body>
</html>

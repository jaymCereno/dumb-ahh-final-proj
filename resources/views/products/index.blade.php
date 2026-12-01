<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

@include('partials.navigation')

<h1>Products</h1>

<p>
    <button onclick="window.location.href='/products/create'">
        Add Product
    </button>
</p>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
    </tr>

    @foreach($products as $product)

    <tr>

        <td>{{ $product->id }}</td>

        <td>

            @if($product->image)

                <img
                    src="{{ asset('uploads/products/' . $product->image) }}"
                    width="80">

            @endif

        </td>

        <td>{{ $product->name }}</td>

        <td>{{ $product->price }}</td>

        <td>{{ $product->stock_quantity }}</td>

        <td>

            <button
                onclick="window.location.href='/products/edit/{{ $product->id }}'">
                Edit
            </button>

            <form
                action="/products/delete/{{ $product->id }}"
                method="POST"
                style="display:inline;">

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    onclick="return confirm('Delete this product?')">
                    Delete
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

</body>
</html>
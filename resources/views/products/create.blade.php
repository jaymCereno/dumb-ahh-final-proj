<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

@include('partials.navigation')

<h1>Add Product</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    method="POST"
    action="/products/create"
    enctype="multipart/form-data">

    @csrf

    <label>Product Name</label><br>

    <input
        type="text"
        name="name"
        value="{{ old('name') }}"
        required>

    <br><br>

    <label>Price</label><br>

    <input
        type="number"
        step="0.01"
        name="price"
        value="{{ old('price') }}"
        required>

    <br><br>

    <label>Stock Quantity</label><br>

    <input
        type="number"
        name="stock_quantity"
        value="{{ old('stock_quantity') }}"
        required>

    <br><br>

    <label>Image</label><br>

    <input
        type="file"
        name="image">

    <br><br>

    <button type="submit">
        Save Product
    </button>

</form>

</body>
</html>
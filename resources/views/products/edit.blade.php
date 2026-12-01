<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

@include('partials.navigation')

<h1>Edit Product</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($product->image)

    <img
        src="{{ asset('uploads/products/' . $product->image) }}"
        width="120">

    <br><br>

@endif

<form
    method="POST"
    action="/products/edit/{{ $product->id }}"
    enctype="multipart/form-data">

    @csrf

    <label>Name</label><br>

    <input
        type="text"
        name="name"
        value="{{ old('name', $product->name) }}"
        required>

    <br><br>

    <label>Price</label><br>

    <input
        type="number"
        step="0.01"
        name="price"
        value="{{ old('price', $product->price) }}"
        required>

    <br><br>

    <label>Stock Quantity</label><br>

    <input
        type="number"
        name="stock_quantity"
        value="{{ old('stock_quantity', $product->stock_quantity) }}"
        required>

    <br><br>

    <label>New Image (Optional)</label><br>

    <input
        type="file"
        name="image">

    <br><br>

    <button type="submit">
        Update Product
    </button>

</form>

</body>
</html>
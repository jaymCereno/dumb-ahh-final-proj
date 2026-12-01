<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
</head>
<body>

@include('partials.navigation')

<h1>Edit Customer</h1>

@if ($errors->any())

    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

@endif

<form method="POST"
      action="/customers/edit/{{ $customer->id }}">

    @csrf

    <label>Full Name</label><br>

    <input
        type="text"
        name="full_name"
        value="{{ old('full_name', $customer->full_name) }}"
        required>

    <br><br>

    <label>Email</label><br>

    <input
        type="email"
        name="email"
        value="{{ old('email', $customer->email) }}"
        required>

    <br><br>

    <label>Phone</label><br>

    <input
        type="text"
        name="phone"
        value="{{ old('phone', $customer->phone) }}"
        required>

    <br><br>

    <button type="submit">
        Update Customer
    </button>

</form>

</body>
</html>
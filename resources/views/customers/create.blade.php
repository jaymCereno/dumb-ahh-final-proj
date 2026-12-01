<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
</head>
<body>

@include('partials.navigation')

<h1>Add Customer</h1>

@if ($errors->any())

    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

@endif

<form method="POST" action="/customers/create">

    @csrf

    <label>Full Name</label><br>

    <input
        type="text"
        name="full_name"
        value="{{ old('full_name') }}"
        required>

    <br><br>

    <label>Email</label><br>

    <input
        type="email"
        name="email"
        value="{{ old('email') }}"
        required>

    <br><br>

    <label>Phone</label><br>

    <input
        type="text"
        name="phone"
        value="{{ old('phone') }}"
        required>

    <br><br>

    <button type="submit">
        Save Customer
    </button>

</form>

</body>
</html>
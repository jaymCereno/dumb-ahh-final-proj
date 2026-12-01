<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
</head>
<body>

@include('partials.navigation')

<h1>Add User</h1>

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
      action="/users/create"
      enctype="multipart/form-data">

    @csrf

    <label>Username</label><br>
    <input
        type="text"
        name="username"
        value="{{ old('username') }}"
        required>

    <br><br>

    <label>Full Name</label><br>
    <input
        type="text"
        name="full_name"
        value="{{ old('full_name') }}"
        required>

    <br><br>

    <label>Password</label><br>
    <input
        type="password"
        name="password"
        required>

    <br><br>

    <label>Avatar</label><br>
    <input
        type="file"
        name="avatar">

    <br><br>

    <button type="submit">
        Save User
    </button>

</form>

</body>
</html>
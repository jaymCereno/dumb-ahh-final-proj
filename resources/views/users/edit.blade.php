<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

@include('partials.navigation')

<h1>Edit User</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($user->avatar)
    <img
        src="{{ asset('uploads/avatars/' . $user->avatar) }}"
        width="100">

    <br><br>
@endif

<form method="POST"
      action="/users/edit/{{ $user->id }}"
      enctype="multipart/form-data">

    @csrf

    <label>Username</label><br>
    <input
        type="text"
        name="username"
        value="{{ old('username', $user->username) }}"
        required>

    <br><br>

    <label>Full Name</label><br>
    <input
        type="text"
        name="full_name"
        value="{{ old('full_name', $user->full_name) }}"
        required>

    <br><br>

    <label>New Avatar</label><br>
    <input
        type="file"
        name="avatar">

    <br><br>

    <button type="submit">
        Update User
    </button>

</form>

</body>
</html>
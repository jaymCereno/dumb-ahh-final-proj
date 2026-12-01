<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
<body>

@include('partials.navigation')

<h1>Users</h1>

<p>
    <button onclick="window.location.href='/users/create'">
        Add User
    </button>
</p>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Avatar</th>
        <th>Username</th>
        <th>Full Name</th>
        <th>Actions</th>
    </tr>

    @foreach($users as $user)

    <tr>

        <td>{{ $user->id }}</td>

        <td>

            @if(!empty($user->avatar))

                <img
                    src="{{ asset('uploads/avatars/' . $user->avatar) }}"
                    width="80">

            @endif

        </td>

        <td>{{ $user->username }}</td>

        <td>{{ $user->full_name }}</td>

        <td>

            <button
                onclick="window.location.href='/users/edit/{{ $user->id }}'">
                Edit
            </button>

            <form
                action="/users/delete/{{ $user->id }}"
                method="POST"
                style="display:inline;">

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    onclick="return confirm('Delete this user?')">
                    Delete
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

</body>
</html>
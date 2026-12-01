<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
</head>
<body>

@include('partials.navigation')

<h1>Customers</h1>

<p>
    <button onclick="window.location.href='/customers/create'">
        Add Customer
    </button>
</p>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    @foreach($customers as $customer)

    <tr>

        <td>{{ $customer->id }}</td>

        <td>{{ $customer->full_name }}</td>

        <td>{{ $customer->email }}</td>

        <td>{{ $customer->phone }}</td>

        <td>

            <button
                onclick="window.location.href='/customers/edit/{{ $customer->id }}'">
                Edit
            </button>

            <form
                action="/customers/delete/{{ $customer->id }}"
                method="POST"
                style="display:inline;">

                @csrf

                @method('DELETE')

                <button
                    type="submit"
                    onclick="return confirm('Delete this customer?')">
                    Delete
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

</body>
</html>
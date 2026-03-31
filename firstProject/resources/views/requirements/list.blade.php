<!DOCTYPE html>
<html>

<head>
    <title>My Requirements</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h2 {
            margin: 0;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            margin-left: 5px;
        }

        .add {
            background: #38a169;
        }

        .logout {
            background: #e53e3e;
        }

        .add:hover {
            background: #2f855a;
        }

        .logout:hover {
            background: #c53030;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: #667eea;
            color: white;
        }

        tr {
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>My Requirements</h2>

        <div>
            <a href="{{ route('customers') }}" class="btn add">Customer List</a>
            <a href="{{ route('requirements.create') }}" class="btn add">+ Add</a>
            <a href="{{ route('logout') }}" class="btn logout">Logout</a>
        </div>
    </div>

    @if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Created</th>
        </tr>

        @forelse($requirements as $r)
        <tr>
            <td>{{ $r->id }}</td>
            <td>{{ $r->title }}</td>
            <td>{{ $r->description }}</td>
            <td>{{ $r->created_at->format('d M Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="empty">No Requirements Found</td>
        </tr>
        @endforelse

    </table>

</body>

</html>
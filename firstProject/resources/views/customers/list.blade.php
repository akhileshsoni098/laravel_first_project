<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>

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

        .logout {
            padding: 8px 15px;
            background: #e53e3e;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .logout:hover {
            background: #c53030;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #667eea;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>Customer List</h2>
    <a href="{{ route('logout') }}" class="logout">Logout</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Gender</th>
    <th>State</th>
    <th>Country</th>
    <th>DOB</th>
</tr>

@foreach($customers as $c)
<tr>
    <td>{{ $c->id }}</td>
    <td>{{ $c->name }}</td>
    <td>{{ $c->email }}</td>
    <td>{{ $c->phone }}</td>
    <td>{{ $c->gender }}</td>
    <td>{{ $c->state }}</td>
    <td>{{ $c->country }}</td>
    <td>{{ $c->dob }}</td>
</tr>
@endforeach

</table>


<div style="margin-top:20px; text-align:center;">

    <a href="{{ route('requirements.create') }}"
       style="
        display:inline-block;
        padding:10px 18px;
        margin:5px;
        background:linear-gradient(135deg,#38a169,#2f855a);
        color:white;
        text-decoration:none;
        border-radius:8px;
        font-weight:600;
        box-shadow:0 4px 10px rgba(0,0,0,0.15);
        transition:0.3s;
       "
       onmouseover="this.style.transform='scale(1.05)'"
       onmouseout="this.style.transform='scale(1)'"
    >
        ➕ Add Requirement
    </a>

    <a href="{{ route('requirements') }}"
       style="
        display:inline-block;
        padding:10px 18px;
        margin:5px;
        background:linear-gradient(135deg,#667eea,#5a67d8);
        color:white;
        text-decoration:none;
        border-radius:8px;
        font-weight:600;
        box-shadow:0 4px 10px rgba(0,0,0,0.15);
        transition:0.3s;
       "
       onmouseover="this.style.transform='scale(1.05)'"
       onmouseout="this.style.transform='scale(1)'"
    >
        📋 View My Requirements
    </a>

</div>

</body>
</html>
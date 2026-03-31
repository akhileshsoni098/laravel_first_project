<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 25px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #5a67d8;
        }

        .link {
            text-align: center;
            margin-top: 10px;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Register</h2>

    <form method="POST" action="{{ route('register.store') }}" autocomplete="off">
        @csrf

        <input name="name" placeholder="Name" value="{{ old('name') }}">
        <span class="error">@error('name') {{ $message }} @enderror</span>

        <input name="email" placeholder="Email" value="{{ old('email') }}" autocomplete="new-email">
        <span class="error">@error('email') {{ $message }} @enderror</span>

        <input name="phone" placeholder="Phone" value="{{ old('phone') }}">

        <select type="radio" name="gender">
            <option value="">Gender</option>
            <option value="M">Male</option>
            <option value="F">Female</option>
        </select>

        <input name="state" placeholder="State">
        <input name="country" placeholder="Country">
        <input type="date" name="dob" value="{{ old('dob') }}">

        <input type="password" name="password" placeholder="Password" autocomplete="new-password">
        <span class="error">@error('password') {{ $message }} @enderror</span>

        <button>Register</button>
    </form>

    <div class="link">
        <a href="{{ route('login') }}">Already have account? Login</a>
    </div>
</div>

</body>
</html>


<!-- $ php artisan make:view customers.list -->
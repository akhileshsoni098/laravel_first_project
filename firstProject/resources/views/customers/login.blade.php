<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #11998e, #38ef7d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 25px;
            width: 300px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #11998e;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #0f7c73;
        }

        .msg {
            text-align: center;
            font-size: 14px;
        }

        .error { color: red; }
        .success { color: green; }

        .link {
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Login</h2>

    @if(session('error'))
        <p class="msg error">{{ session('error') }}</p>
    @endif

    @if(session('success'))
        <p class="msg success">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('login.post') }}" autocomplete="off">
        @csrf
        <input name="email" placeholder="Email" autocomplete="off">
        <input type="password" name="password" placeholder="Password" autocomplete="new-password">
        <button>Login</button>
    </form>

    <div class="link">
        <a href="{{ route('register') }}">Create account</a>
    </div>
</div>

</body>
</html>
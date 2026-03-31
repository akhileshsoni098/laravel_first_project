<!DOCTYPE html>
<html>
<head>
    <title>Add Requirement</title>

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
            background: #fff;
            padding: 25px;
            width: 400px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        textarea {
            resize: none;
            height: 100px;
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

        .back {
            text-decoration: none;
            color: #667eea;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Add Requirement</h2>

    <form method="POST" action="{{ route('requirements.store') }}">
        @csrf

        <input name="title" placeholder="Requirement Title" value="{{ old('title') }}">
        @error('title') <small style="color:red">{{ $message }}</small> @enderror

        <textarea name="description" placeholder="Description">{{ old('description') }}</textarea>

        <button>Add Requirement</button>
    </form>

    <div class="link">
        <a href="{{ route('requirements') }}" class="back">← Back to List</a>
    </div>
</div>

</body>
</html>
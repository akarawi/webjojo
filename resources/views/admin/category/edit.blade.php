<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไข Category | Dashboard</title>
    @vite(['resources/css/dash.css', 'resources/css/sitebar.css', 'resources/css/form.css'])
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #0069d9;
        }

        .flash-success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #007bff;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>แก้ไข Category</h2>

        {{-- Flash message --}}
        @if(session('success'))
            <div class="flash-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ฟอร์มแก้ไข Category --}}
        <form action="{{ route('update.category', $category->id) }}" method="POST">
            @csrf

            <input type="text" name="name" value="{{ $category->name }}" required>

            <button type="submit">บันทึกการแก้ไข</button>
        </form>

        <a href="{{ route('dashboard') }}" class="back-link">← กลับไปหน้า Dashboard</a>
    </div>

</body>
</html>

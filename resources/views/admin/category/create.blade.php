<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่ม Category | Dashboard</title>
    @vite(['resources/css/dash.css', 'resources/css/sitebar.css', 'resources/css/form.css'])
    <style>
        /* ตัวอย่างสไตล์ง่ายๆ ถ้าไม่มีไฟล์ form.css */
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
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #45a049;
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
            color: #4CAF50;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>เพิ่ม Category ใหม่</h2>

        {{-- Flash message --}}
        @if(session('success'))
            <div class="flash-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Form เพิ่ม Category --}}
        <form action="{{ route('store.category') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="ชื่อ Category" required maxlength="25">
            <button type="submit">เพิ่ม Category</button>
        </form>

        <a href="{{ route('dashboard') }}" class="back-link">← กลับไปหน้า Dashboard</a>
    </div>

</body>
</html>

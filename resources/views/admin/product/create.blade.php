<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>
    @vite(['resources/css/productcreate.css'])
</head>
<body>
    <div class="register-container">
        <h2>Create Product</h2>

        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="text" name="description" placeholder="Product Description" required>
            <input type="text" name="price" placeholder="Price" required>
            <input type="number" name="stock" placeholder="Stock" required>
            <input type="file" name="image" placeholder="Image file" required>

            <!-- เลือก Category -->
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                @foreach($categoryList as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            <button type="submit">Create Product</button>
        </form>

        <div class="login-link">
            <a href="{{ route('dashboard') }}">กลับหน้า dashboard</a>
        </div>
    </div>
</body>
</html>

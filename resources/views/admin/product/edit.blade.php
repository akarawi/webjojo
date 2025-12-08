<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    @vite(['resources/css/productcreate.css'])
</head>
<body>

    <div class="register-container">
        <h2>Edit Product</h2>

        {{-- Flash success --}}
        @if(session('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('product.update', $product->id) }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="text" 
                   name="name" 
                   value="{{ $product->name }}" 
                   placeholder="Product Name" 
                   required>

            <input type="text" 
                   name="description" 
                   value="{{ $product->description }}" 
                   placeholder="Product Description" 
                   required>

            <input type="text" 
                   name="price" 
                   value="{{ $product->price }}" 
                   placeholder="Price" 
                   required>

            <input type="number" 
                   name="stock" 
                   value="{{ $product->stock }}" 
                   placeholder="Stock" 
                   required>

            {{-- แสดงรูปเดิม --}}
            <div style="margin-top:10px; text-align:center;">
                <p>Current Image</p>
                <img src="{{ asset('images/products/' . $product->image) }}" 
                     alt="Product Image"
                     style="width:120px; height:auto; border-radius:8px;">
            </div>

            {{-- อัปโหลดรูปใหม่ --}}
            <input type="file" name="image">

            <!-- เลือก Category -->
            <select name="category_id" required>
                @foreach($categoryList as $cat)
                    <option value="{{ $cat->id }}"
                        {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Update Product</button>
        </form>

        <div class="login-link">
            <a href="{{ route('dashboard') }}">กลับหน้า dashboard</a>
        </div>
    </div>

</body>
</html>

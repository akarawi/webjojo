<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products in Category</title>

    {{-- ใช้ CSS ชุดเดียวกับ Dashboard --}}
    @vite(['resources/css/productlist.css', 'resources/css/navigation.css', 'resources/css/sitebar.css'])
</head>

<body>

    {{-- Navigation --}}
    <nav>@include('layout.navigation')</nav>

    <div class="main-layout">

        {{-- Sidebar --}}
        <aside>@include('layout.sitebar', ['categories' => $category])</aside>

        {{-- Content --}}
        <div class="content">

            <div class="page-header">
                <h1>สินค้าในหมวด: <span class="highlight">{{ $currentCategory->name }}</span></h1>

                <div class="header-buttons">
                    <a href="{{ route('product.create') }}" class="btn-add">+ เพิ่มสินค้า</a>
                    <a href="{{ route('dashboard') }}" class="btn-back">กลับหน้า Dashboard</a>
                </div>
            </div>

            @if ($products->count() == 0)
                <div class="empty-box">
                    <p>ยังไม่มีสินค้าในหมวดนี้</p>
                </div>
            @else
                <div class="table-container">
                    <table class="green-table">
                        <thead>
                            <tr>
                                <th>รูป</th>
                                <th>ID</th>
                                <th>ชื่อสินค้า</th>
                                <th>ราคา</th>
                                <th>สต็อก</th>
                                <th>TOOLS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td><img src="{{ $product->image }}" width="60"></td>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ number_format($product->price, 2) }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>
                                        <a href="" class="table-btn btn-edit">แก้ไข</a>
                                        <a href="" class="table-btn btn-delete" onclick="return confirm('ลบสินค้านี้?')">ลบ</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            @endif

        </div>
    </div>

</body>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.querySelector('.sidebar-toggle');
        const sidebar = document.querySelector('.sidebar');
        const content = document.querySelector('.content');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('hidden');   // ซ่อน/แสดง Sidebar
            content.classList.toggle('expanded'); // ขยาย content เต็มพื้นที่
        });
    });
</script>

</html>
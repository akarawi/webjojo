<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Dashboard</title>

    {{-- Vite CSS ของ Dashboard --}}
    @vite(['resources/css/dash.css', 'resources/css/navigation.css', 'resources/css/sitebar.css'])
</head>

<body>

    <nav>@include('layout.navigation')</nav>

    {{-- โครงสร้างหลัก: Sidebar และ Content --}}
    <div class="main-layout">
        <aside>@include('layout.sitebar', ['categories' => $category])</aside>

        {{-- Content --}}
        <div class="content">
            <h1>Dashboard Overview</h1>

            <div class="cards">
                <div class="card">
                    <h2>Users</h2>
                    <p>{{ $usersCount }}</p>
                </div>

                <div class="card">
                    <h2>Admins</h2>
                    <p>{{ $adminsCount }}</p>
                </div>
                <div class="card">
                    <h2>Products</h2>
                    <p>{{ $productsCount }}</p>
                </div>
                <div class="card">
                    <h2>Sales</h2>
                    <p>฿{{ number_format($totalSales) }}</p>
                </div>
                <div class="card">
                    <h2>Categories</h2>
                    <p>{{ $categoriesCount }}</p>
                </div>
            </div>

            <div class="recent-activity mt-4">
                <h2>รายการสั่งซื้อ (Orders)</h2>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ผู้สั่งซื้อ</th>
                            <th>สินค้า</th>
                            <th>ราคารวม</th>
                            <th>สถานะ</th>
                            <th>วันที่สั่งซื้อ</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->user->username ?? 'N/A' }}</td>
                                <td>
                                    @foreach ($order->items as $item)
                                        {{ $item->product->name ?? 'deleted' }}
                                        (x{{ $item->quantity }})<br>
                                    @endforeach
                                </td>
                                <td>฿{{ number_format($order->total_price) }}</td>
                                <td>
                                    <span class="badge {{ $order->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>


    </div>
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
</body>

</html>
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
        <aside>@include('layout.sitebar',['categories' => $category])</aside>
        
        {{-- Content --}}
        <div class="content">
            <h1>Dashboard Overview</h1>

            <div class="cards">
                <div class="card">  
                    <h2>Users</h2>
                    <p>124</p>
                </div>
                <div class="card">
                    <h2>Products</h2>
                    <p>58</p>
                </div>
                <div class="card">
                    <h2>Sales</h2>
                    <p>฿42,300</p>
                </div>
                <div class="card">
                    <h2>Categories</h2>
                    <p>3</p>
                </div>
            </div>
        </div>

        
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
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
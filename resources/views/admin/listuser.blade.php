<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Dashboard</title>

    {{-- Vite CSS ของ Dashboard --}}
    @vite(['resources/css/listuser.css', 'resources/css/navigation.css', 'resources/css/sitebar.css'])
</head>

<body>

    <nav>@include('layout.navigation')</nav>

    {{-- โครงสร้างหลัก: Sidebar และ Content --}}
    <div class="main-layout">
        <aside>@include('layout.sitebar',['categories' => $category])</aside>

        {{-- Content --}}
        <div class="content">
            <h1>List Users</h1>

            <div class="recent-activity">
                <h2>Recent Activity</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>UserName</th>
                            <th>FirstName</th>
                            <th>LastName</th>
                            <th>PhoneNumber</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tool</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($users as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>{{ $row->username }}</td>
                                <td>{{ $row->fname}}</td>
                                <td>{{ $row->lname }}</td>
                                <td>{{ $row->phonenumber}}</td>
                                <td>{{ $row->email}}</td>
                                <td>{{ $row->role}}</td>
                                <td>
                                    <div class="action-wrapper">
                                        <!-- ปุ่มแก้ไข -->
                                        <a href="">
                                            <button class="action-btn edit">
                                                แก้ไข
                                            </button></a>

                                        <!-- ปุ่มลบ -->
                                        <form action="{{ route('deleteUser', $row->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete"
                                                onclick="return confirm('ยืนยันการลบผู้ใช้?')">
                                                ลบ
                                            </button>
                                        </form>
                                        <form action="{{ route('ChangeStatus', $row->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="action-btn ban"
                                                onclick="return confirm('ยืนยันที่จะเปลี่ยนสถานะผู้ใช้นี้เป็น BANNED?')">
                                                BAN
                                            </button>
                                        </form>

                                    </div>
                                </td>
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
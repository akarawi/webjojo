<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/authcss/register.css'])
</head>
<body>
     <div class="register-container">
        <h2>Edit User</h2>

        
        <form action="{{ route('updateUser', $user->id) }}" method="POST" class="edit-form">
                @csrf
                @method('PUT')

                <label>Username</label>
                <input type="text" name="username" value="{{ $user->username }}" required>

                <label>First Name</label>
                <input type="text" name="fname" value="{{ $user->fname }}" required>

                <label>Last Name</label>
                <input type="text" name="lname" value="{{ $user->lname }}" required>

                <label>Phone Number</label>
                <input type="text" name="phonenumber" value="{{ $user->phonenumber }}" required>

                <label>Email</label>
                <input type="email" name="email" value="{{ $user->email }}" required>

                <label>Role</label>
                <select name="role">
                    <option value="user"  {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>

                <button type="submit" class="save-btn">อัปเดต</button>
            </form>

        <div class="login-link">
            go back to dashboard <a href="/admin/dashboard">Dashboard</a>
        </div>
    </div>
</body>
</html>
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
        <h2>Create Account</h2>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('auth.registercreate') }}" method="POST">
            @csrf
            <input type="text" name="username" placeholder="UserName" value="{{ old('username') }}" required>
            <input type="text" name="firstname" placeholder="FirstName" value="{{ old('firstname') }}" required>
            <input type="text" name="lastname" placeholder="LastName" value="{{ old('lastname') }}" required>
            <input type="tel" name="phonenumber" placeholder="PhoneNumber" value="{{ old('phonenumber') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="/login">Login</a>
        </div>
    </div>
</body>
</html>

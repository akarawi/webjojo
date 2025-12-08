<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // แสดงหน้า register
    public function registerPage()
    {
        return view('auth.register');
    }

    // แสดงหน้า login
    public function loginPage()
    {
        return view('auth.login');
    }

    // บันทึกข้อมูล Register
    public function register(Request $request)
    {
        // กำหนดข้อความ Validation แบบ custom
        $messages = [
            'email.unique' => 'อีเมลนี้ถูกใช้งานแล้ว กรุณาใช้อีเมลอื่น',
            'username.unique' => 'Username นี้ถูกใช้งานแล้ว',
            'password.confirmed' => 'รหัสผ่านไม่ตรงกัน',
        ];
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'phonenumber' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5|confirmed',
        ],$messages);

        User::create([
            'username' => $request->username,
            'fname' => $request->firstname,
            'lname' => $request->lastname,
            'phonenumber' => $request->phonenumber,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'สมัครสมาชิกสำเร็จ!');
    }

    //ระบบ login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            } elseif ($user->role === 'user') {
                return redirect('/');
            } else {
                Auth::logout();
                return back()->withErrors(['email' => 'Role ไม่ถูกต้อง']);
            }

        }

        return back()->withErrors([
            'email' => 'Email หรือ Password ไม่ถูกต้อง',
        ]);
    }

    //ระบบ  logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

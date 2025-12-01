<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //แสดงรายการ admin
    public function listadmin()
    {
        $users = User::where('role', 'admin')->get();
        return view("admin.listuser_admin", compact("users"));
    }

    //แสดงรายการ user
    public function listuser()
    {
        $users = User::where('role', 'user')
            ->where('status', '!=', 'banned') // ไม่เอาผู้ใช้ที่ถูก banned
            ->get();

        return view("admin.listuser", compact("users"));
    }

    //แสดงรายการ banuser
    public function listbanuser()
    {
        $users = User::where('status', 'banned')->get();
        return view("admin.listbanuser", compact("users"));
    }

    //func เปลี่ยน staatus user
    public function ChangeStatus($id)
    {
        $user = User::findOrFail($id);

        // สลับสถานะ: active -> banned, banned -> active
        if ($user->status === 'active') {
            $user->status = 'banned';
        } elseif ($user->status === 'banned') {
            $user->status = 'active';
        }

        $user->save();

        return back()->with('success', 'เปลี่ยนสถานะผู้ใช้เรียบร้อยแล้ว');
    }


    //func ลบ user
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // ป้องกันการลบ admin ตัวเอง (ถ้าต้องการ)
        if (auth()->user()->id == $user->id) {
            return back()->with('error', 'ไม่สามารถลบผู้ใช้ของตัวเองได้');
        }

        $user->delete();

        return back()->with('success', 'ลบผู้ใช้เรียบร้อยแล้ว');
    }

}

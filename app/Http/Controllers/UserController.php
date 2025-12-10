<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Category;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //แสดงรายการ admin
    public function listadmin()
    {
        $users = User::where('role', 'admin')->get();
         $category = Category::all();
        return view("admin.listuser_admin", compact("users",'category'));
    }

    //แสดงรายการ user
    public function listuser()
    {    $category = Category::all(); 
        $users = User::where('role', 'user')
            ->where('status', '!=', 'banned') // ไม่เอาผู้ใช้ที่ถูก banned
            ->get();

        return view("admin.listuser", compact("users",'category'));
    }

    //แสดงรายการ banuser
    public function listbanuser()
    {
         $category = Category::all(); // ดึง categories
        $users = User::where('status', 'banned')->get();
        return view("admin.listbanuser", compact("users",'category'));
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


    public function edit($id)
{
    $user = User::findOrFail($id);
    return view('admin.useredit', compact('user'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'username' => 'required|max:50',
        'fname' => 'required|max:50',
        'lname' => 'required|max:50',
        'phonenumber' => 'required|max:20',
        'email' => 'required|email',
        'role' => 'required'
    ]);

    $user = User::findOrFail($id);

    $user->update([
        'username' => $request->username,
        'fname' => $request->fname,
        'lname' => $request->lname,
        'phonenumber' => $request->phonenumber,
        'email' => $request->email,
        'role' => $request->role
    ]);

    return redirect()->route('listuser')->with('success', 'แก้ไขข้อมูลสำเร็จ!');
}

}

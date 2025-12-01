<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users = User::where('role','admin')->get();
         return view("admin.listuser_admin", compact("users"));
    }
}

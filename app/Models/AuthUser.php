<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as AuthenticatableBase;

class AuthUser extends AuthenticatableBase
{
    use HasFactory, Authenticatable;

    protected $table = 'users'; // ใช้ตารางเดียวกัน
    protected $fillable = [
        'username',
        'fname',
        'lname',
        'phonenumber',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}

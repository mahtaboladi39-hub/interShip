<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // این ستون‌ها اجازه دارند با کد مقداردهی شوند
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // برای امنیت، پسورد هنگام خروجی گرفتن پنهان می‌ماند
    protected $hidden = [
        'password',
    ];
}

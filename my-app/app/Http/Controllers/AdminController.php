<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin; // وارد کردن مدل ادمین
use Illuminate\Support\Facades\Hash; // ابزار رمزنگاری پسورد

class AdminController extends Controller
{
    // متد ثبت‌نام ادمین
    public function register(Request $request)
    {
        // 1. اعتبارسنجی ورودی‌ها
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
        ]);

        // 2. ساخت ادمین و رمزنگاری پسورد
        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // هش کردن پسورد برای امنیت
        ]);

        // 3. ارسال پاسخ موفقیت‌آمیز
        return response()->json([
            'message' => 'Admin registered successfully',
            'admin' => $admin
        ], 201);
    }
        // متد ورود ادمین
   public function login(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $admin = Admin::where('email', $validated['email'])->first();

    if (!$admin || !Hash::check($validated['password'], $admin->password)) {
        return response()->json([
            'message' => 'Invalid credentials',
        ], 401);
    }

    // ساخت توکن فقط پس از ورود موفق
    $token = $admin->createToken('admin-token')->plainTextToken;

    return response()->json([
        'message' => 'Login successful',
        'token' => $token,
        'admin' => $admin,
    ], 200);
}


}

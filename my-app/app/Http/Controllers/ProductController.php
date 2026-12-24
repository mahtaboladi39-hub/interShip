<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // مدل محصول را می‌آوریم تا بتوانیم با جدول کار کنیم

class ProductController extends Controller
{
    // تسک 1: ذخیره محصول جدید (store product)
    public function store(Request $request)
    {
        // 1. اعتبارسنجی ورودی‌ها
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price' => 'required|integer|min:0',
        ]);

        // 2. ساخت و ذخیره در دیتابیس
        $product = Product::create($validated);

        // 3. ارسال پاسخ به کاربر
        return response()->json([
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    // تسک 2: ویرایش محصول با آیدی (update product by id)
    public function update(Request $request, $id)
    {
        // 1. پیدا کردن محصول با آیدی (اگر پیدا نشد خطای 404 می‌دهد)
        $product = Product::findOrFail($id);

        // 2. اعتبارسنجی ورودی‌های جدید
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'price' => 'required|integer|min:0',
        ]);

        // 3. آپدیت کردن محصول در دیتابیس
        $product->update($validated);

        // 4. بازگرداندن پاسخ
        return response()->json([
            'message' => 'Product updated successfully',
            'data' => $product
        ]);
    }
      // تسک 3: حذف محصول با آیدی (delete product by id)
    public function destroy($id)
    {
        // 1. پیدا کردن محصول با آیدی
        $product = Product::findOrFail($id);

        // 2. حذف محصول از دیتابیس
        $product->delete();

        // 3. ارسال پاسخ موفقیت
        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }
    // تسک 4: دریافت همه محصولات (get products)
public function index()
{
    // گرفتن همه محصولات از دیتابیس
    $products = Product::all();

    // فرستادن فهرست به صورت JSON
    return response()->json([
        'data' => $products
    ]);
}
    // تسک 5: دریافت یک محصول تکی با آیدی (get product by id)
    public function show($id)
    {
        // 1. پیدا کردن محصول با شناسه (اگر نبود خطای 404 می‌دهد)
        $product = Product::findOrFail($id);

        // 2. بازگرداندن اطلاعات محصول
        return response()->json([
            'data' => $product
        ]);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    // این یعنی فقط این ۳ تا ستون اجازه پر شدن دارند
    protected $fillable = ['title', 'description', 'price'];
}

// ۱. گرفتن تمام محصولات جدول:
$allProducts = Product::all();

// ۲. پیدا کردن یک محصول بر اساس id (مثلاً محصول شماره ۵):
$product = Product::find(5);

// ۳. شرط گذاشتن (مثلاً محصولاتی که قیمتشان بالاتر از ۲۰۰۰۰ است):
$expensive = Product::where('price', '>', 20000)->get();

// ۴. گرفتن اولین ردیفی که پیدا کرد:
$firstProduct = Product::first();

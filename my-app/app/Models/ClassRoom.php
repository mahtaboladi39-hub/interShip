<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    // نام جدول در دیتابیس
    protected $table = 'class_rooms';

    // فیلدهایی که اجازه داریم پر کنیم
    protected $fillable = ['title'];

    // رابطه چندبه‌چند با دانشجوها
    public function students()
    {
        return $this->belongsToMany(Student::class, 'class_student', 'class_room_id', 'student_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Student extends Model
{
    // فیلدهایی که اجازه داریم پر کنیم
    protected $fillable = ['name'];

    // رابطه چندبه‌چند با کلاس‌ها
    public function classRooms()
    {
        return $this->belongsToMany(ClassRoom::class, 'class_student', 'student_id', 'class_room_id');
    }
}

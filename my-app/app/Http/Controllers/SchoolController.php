<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassRoom;

class SchoolController extends Controller
{
    // ۱. تسک: add-student (ثبت دانشجو)
    public function addStudent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $student = Student::create([
            'name' => $validated['name'],
        ]);

        return response()->json([
            'message' => 'دانشجو با موفقیت ثبت شد',
            'data' => $student,
        ], 201);
    }

    // ۲. تسک: add-class (ثبت کلاس)
    public function addClass(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
        ]);

        $classRoom = ClassRoom::create([
            'title' => $validated['title'],
        ]);

        return response()->json([
            'message' => 'کلاس با موفقیت ثبت شد',
            'data' => $classRoom,
        ], 201);
    }
        // ۳. تسک: add-student-to-class (افزودن دانشجو به کلاس)
    public function addStudentToClass(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_room_id' => 'required|exists:class_rooms,id',
        ]);

        $student = Student::findOrFail($validated['student_id']);

        // وصل کردن دانشجو به کلاس در جدول واسط (بدون ثبت تکراری با syncWithoutDetaching)
        $student->classRooms()->syncWithoutDetaching([$validated['class_room_id']]);

        return response()->json([
            'message' => 'دانشجو با موفقیت به کلاس اضافه شد',
        ], 200);
    }
        // ۴. تسک: get-class-students-by-class-id (دانشجویان یک کلاس با آیدی کلاس)
    public function getClassStudents($id)
    {
        $classRoom = ClassRoom::with('students')->findOrFail($id);

        return response()->json([
            'class_id' => $classRoom->id,
            'class_title' => $classRoom->title,
            'students' => $classRoom->students,
        ], 200);
    }


}

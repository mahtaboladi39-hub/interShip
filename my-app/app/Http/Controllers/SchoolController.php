<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ClassRoom;

class SchoolController extends Controller
{
    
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

    public function addClass(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $classRoom = ClassRoom::create([
            'name' => $validated['name'],
        ]);

        return response()->json([
            'message' => 'کلاس با موفقیت ثبت شد',
            'data' => $classRoom,
        ], 201);
    }

    public function addStudentToClass(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_room_id' => 'required|exists:class_rooms,id',
        ]);

        $classRoom = ClassRoom::findOrFail($validated['class_room_id']);
        $classRoom->students()->syncWithoutDetaching([$validated['student_id']]);

        return response()->json([
            'message' => 'دانشجو با موفقیت به کلاس اضافه شد',
        ], 200);
    }

    public function getClassStudents($id)
    {
        $classRoom = ClassRoom::with('students')->findOrFail($id);

        return response()->json([
            'class_id' => $classRoom->id,
            'class_name' => $classRoom->name,
            'students' => $classRoom->students,
        ], 200);
    }

    public function getStudentClasses($id)
    {
        $student = Student::with('classRooms')->findOrFail($id);

        return response()->json([
            'student_id' => $student->id,
            'student_name' => $student->name,
            'classes' => $student->classRooms,
        ], 200);
    }
}

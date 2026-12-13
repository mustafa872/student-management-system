<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // Check permission to view the students list.
        $this->authorize('viewAny', Student::class);

        // Retrieve only students owned by the authenticated user.
        $students = Student::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(5);

        // Return the results as JSON.
        return response()->json([
            'message' => 'Students retrieved successfully',
            'data' => $students,
        ], 200);
    }
    public function show(Student $student)
    {
        $this->authorize('view', $student);

        return response()->json([
            'message' => 'Student retrieved successfully',
            'data' => $student,
        ], 200);
    }
}

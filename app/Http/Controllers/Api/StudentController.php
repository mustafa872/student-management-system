<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Events\StudentCreated;
use App\Http\Requests\StoreStudentRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateStudentRequest;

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

    public function store(StoreStudentRequest $request)
    {
        // التدقيق
        $validated = $request->validated();

        // حفظ الصورة
        $path = $request->file('image')->store('students', 'public');

        try {
            // حفظ الطالب ومواده
            $student = DB::transaction(function () use ($request, $validated, $path) {
                $student = Student::create([
                    ...$validated,
                    'image' => $path,
                    'user_id' => $request->user()->id,
                ]);
                $student->courses()->sync($validated['courses'] ?? []);

                return $student;
            });
        } catch (\Throwable $exception) {
            // إذا فشل الحفظ، امسح الصورة
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        // أعلن إن طالب انضاف
        StudentCreated::dispatch($student);

        // وصل الاستلام
        return response()->json([
            'message' => 'Student created successfully',
            'data' => $student,
        ], 201);
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        // التدقيق
        $validated = $request->validated();
        unset($validated['image']);

        $oldImage = $student->image;
        $newPath = null;

        // إذا أكو صورة جديدة احفظها
        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('students', 'public');
            $validated['image'] = $newPath;
        }

        try {
            DB::transaction(function () use ($validated, $student) {
                $student->update($validated);

                // غير المواد بس إذا انرسلت
                if (isset($validated['courses'])) {
                    $student->courses()->sync($validated['courses']);
                }
            });
        } catch (\Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $exception;
        }

        // امسح الصورة القديمة بعد النجاح
        if ($newPath && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $student,
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class StudentController extends Controller
{
    // GET: List all students
    public function index()
    {
        $students = Student::all();
        return response()->json([
            'status' => 'Success',
            'data' => $students
        ], Response::HTTP_OK);
    }

    // GET: Get student by ID
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Not found',
                'message' => 'Student not found'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'status' => 'Success',
            'data' => $student
        ], Response::HTTP_OK);
    }

    // POST: Create a student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string|unique:students',
            'email' => 'required|email',
            'jurusan' => 'required|string'
        ]);

        try {
            $student = Student::create($validated);
            return response()->json([
                'status' => 'Success',
                'data' => $student
            ], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Failed',
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    // PUT: Edit a student
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Not found',
                'message' => 'Student not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'nama' => 'string',
            'nim' => 'string|unique:students,nim,' . $id,
            'email' => 'email',
            'jurusan' => 'string'
        ]);

        $student->update($validated);

        return response()->json([
            'status' => 'Success',
            'data' => $student
        ], Response::HTTP_OK);
    }

    // DELETE: Delete a student
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Not found',
                'message' => 'Student not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $student->delete();

        return response()->json([
            'status' => 'Success',
            'message' => 'Student deleted successfully'
        ], Response::HTTP_OK);
    }
}

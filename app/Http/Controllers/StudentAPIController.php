<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

         $students = Student::all();

        return response()->json([
            'success' => true,
            'message' => 'Students retrieved successfully.',
            'data' => $students
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'required|string|max:255',
            'course'      => 'required|string|max:255',
            'year_level'  => 'required|string|max:50',
            'address'     => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:stundent,email',
            'phone'       => 'required|string|max:20',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Student created successfully.',
            'data' => $student
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Student retrieved successfully.',
            'data' => $student
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
       
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found.'
            ], 404);
        }

        $validated = $request->validate([
            'first_name'  => 'sometimes|required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'sometimes|required|string|max:255',
            'course'      => 'sometimes|required|string|max:255',
            'year_level'  => 'sometimes|required|string|max:50',
            'address'     => 'sometimes|required|string|max:255',
            'email'       => 'sometimes|required|email|max:255|unique:stundent,email,' . $student->id,
            'phone'       => 'sometimes|required|string|max:20',
        ]);

        $student->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Student updated successfully.',
            'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found.'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully.'
        ], 200);
    
    }
}

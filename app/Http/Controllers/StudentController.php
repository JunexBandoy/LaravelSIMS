<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $students = Student::all();

        //   dd($students);

        return view('profile.student', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('students.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'required|string|max:255',
            'course'      => 'required|string|max:255',
            'year_level'  => 'required|string|max:50',
            'address'     => 'required|string|max:255',
            'email'       => 'required|email|unique:stundent,email',
            'phone'       => 'required|string|max:20',
        ]);

        // Save student
        Student::create($validated);

        // Redirect back with success message
        return redirect()
            ->route('students.index')
            ->with('success', 'Student successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        //
        return redirect()->route('students.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        //
        return redirect()->route('students.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
        //
        $validated = $request->validate([
            'first_name'  => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name'   => 'required|string|max:255',
            'course'      => 'required|string|max:255',
            'year_level'  => 'required|string|max:50',
            'address'     => 'required|string|max:255',
            'email'       => 'required|email|unique:stundent,email,' . $student->id,
            'phone'       => 'required|string|max:20',
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student successfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(student $student)
    {
        //
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student successfully deleted!');
    }
}

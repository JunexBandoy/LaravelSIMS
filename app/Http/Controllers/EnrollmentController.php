<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;  

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       // Get enrollment records with student and subject information
    $enrollments = DB::table('enrollment')
        ->join('stundent', 'enrollment.student_id', '=', 'stundent.id')
        ->join('subject', 'enrollment.subject_id', '=', 'subject.id')
        ->select(
            'enrollment.id',
            'enrollment.student_id',
            'enrollment.subject_id',
            'enrollment.enrollment_date',
            'enrollment.school_year',
            'enrollment.semester',
            'enrollment.status',

            'stundent.first_name',
            'stundent.middle_name',
            'stundent.last_name',
            'stundent.email',
            'stundent.course',
            'stundent.year_level',

            'subject.subject_name',
            'subject.subject_code',
            'subject.units'
        )
        ->orderBy('enrollment.id', 'desc')
        ->get();

    // Get students for the Student Name dropdown
    $students = DB::table('stundent')
        ->select('id', 'first_name', 'middle_name', 'last_name')
        ->orderBy('first_name', 'asc')
        ->get();

    // Get subjects for the Subject dropdown
    $subjects = DB::table('subject')
        ->select('id', 'subject_code', 'subject_name')
        ->orderBy('subject_name', 'asc')
        ->get();

    // Return enrollment page with all required data
    return view('profile.enrollment', compact(
        'enrollments',
        'students',
        'subjects'
    ));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return redirect()->route('enrollments.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'student_id'     => 'required|exists:stundent,id',
            'subject_id'     => 'required|exists:subject,id',
            'enrollment_date'=> 'required|date',
            'school_year'    => 'required|string|max:20',
            'semester'       => 'required|string|max:50',
            'status'         => 'required|string|max:50',
        ]);

        // DB::table('enrollment')->insert([
        //     'student_id'      => $validated['student_id'],
        //     'subject_id'      => $validated['subject_id'],
        //     'enrollment_date' => $validated['enrollment_date'],
        //     'school_year'     => $validated['school_year'],
        //     'semester'        => $validated['semester'],
        //     'status'          => $validated['status'],
        //     'created_at'      => now(),
        //     'updated_at'      => now(),
        // ]);

        DB::table('enrollment')->insert($validated);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Enrollment $enrollment)
    {
        //
        return redirect()->route('enrollments.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enrollment $enrollment)
    {
        //
        return redirect()->route('enrollments.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enrollment $enrollment)
    {
        //
        $validated = $request->validate([
            'student_id'     => 'required|exists:stundent,id',
            'subject_id'     => 'required|exists:subject,id',
            'enrollment_date'=> 'required|date',
            'school_year'    => 'required|string|max:20',
            'semester'       => 'required|string|max:50',
            'status'         => 'required|string|max:50',
        ]);

        $enrollment->update($validated);
        return redirect()->route('enrollments.index')->with('success', 'Enrollment successfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        //
         $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment successfully deleted!');
    }
}

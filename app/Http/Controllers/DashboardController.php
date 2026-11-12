<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         // SUMMARY CARDS
        $totalStudents = DB::table('stundent')->count();

        $totalSubjects = DB::table('subject')->count();

        $totalEnrollments = DB::table('enrollment')->count();

        $pendingEnrollments = DB::table('enrollment')
            ->where('status', 'Pending')
            ->count();

        $enrolledCount = DB::table('enrollment')
            ->where('status', 'Enrolled')
            ->count();

        $droppedCount = DB::table('enrollment')
            ->where('status', 'Dropped')
            ->count();


        // ENROLLMENT STATISTICS BY SCHOOL YEAR
        $enrollmentBySchoolYear = DB::table('enrollment')
            ->select(
                'school_year',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('school_year')
            ->orderBy('school_year')
            ->get();

        // Maximum value for chart height
        $maxEnrollment = max(
            1,
            (int) $enrollmentBySchoolYear->max('total')
        );


        // STUDENT DISTRIBUTION BY YEAR LEVEL
        $studentsByYearLevel = DB::table('stundent')
            ->select(
                'year_level',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('year_level')
            ->orderBy('year_level')
            ->get();


        // ENROLLMENT STATUS BREAKDOWN
        $enrollmentStatuses = DB::table('enrollment')
            ->select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->get();


        // RECENTLY REGISTERED STUDENTS
        $recentStudents = DB::table('stundent')
            ->orderByDesc('id')
            ->limit(5)
            ->get();


        // RECENT ENROLLMENT RECORDS
        $recentEnrollments = DB::table('enrollment')
            ->join(
                'stundent',
                'enrollment.student_id',
                '=',
                'stundent.id'
            )
            ->join(
                'subject',
                'enrollment.subject_id',
                '=',
                'subject.id'
            )
            ->select(
                'enrollment.id',
                'enrollment.school_year',
                'enrollment.semester',
                'enrollment.enrollment_date',
                'enrollment.status',
                'stundent.first_name',
                'stundent.middle_name',
                'stundent.last_name',
                'subject.subject_code',
                'subject.subject_name'
            )
            ->orderByDesc('enrollment.id')
            ->limit(5)
            ->get();


        return view('dashboard', compact(
            'totalStudents',
            'totalSubjects',
            'totalEnrollments',
            'pendingEnrollments',
            'enrolledCount',
            'droppedCount',
            'enrollmentBySchoolYear',
            'maxEnrollment',
            'studentsByYearLevel',
            'enrollmentStatuses',
            'recentStudents',
            'recentEnrollments'
        ));

        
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

       
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

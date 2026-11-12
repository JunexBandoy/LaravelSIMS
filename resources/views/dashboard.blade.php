@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="w-full max-w-full p-6   space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Welcome to the Student Information Management System.
                </p>
            </div>

            <div class="text-sm text-slate-500">
                <span class="font-medium text-slate-700">System Overview</span>
                <span class="mx-2">•</span>
                {{ now()->format('F d, Y') }}
            </div>
        </div>


        {{-- SUMMARY CARDS --}}
        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- TOTAL STUDENTS --}}
            <div class="bg-white border  border-slate-200 rounded-xl p-5 shadow-sm min-w-0">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                        ♙
                    </div>
                    <span class="text-xs text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">
                        Students
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Registered Students</p>
                <h2 class="text-3xl font-bold text-slate-800 mt-1">
                    {{ number_format($totalStudents) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">Total student records</p>
            </div>

            {{-- TOTAL SUBJECTS --}}
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm min-w-0">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                        ▤
                    </div>
                    <span class="text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-full">
                        Academics
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Available Subjects</p>
                <h2 class="text-3xl font-bold text-slate-800 mt-1">
                    {{ number_format($totalSubjects) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">Total subject records</p>
            </div>

            {{-- TOTAL ENROLLMENTS --}}
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm min-w-0">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-lg bg-green-50 text-green-600 flex items-center justify-center text-xl">
                        ✓
                    </div>
                    <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full">
                        Records
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Total Enrollments</p>
                <h2 class="text-3xl font-bold text-slate-800 mt-1">
                    {{ number_format($totalEnrollments) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">All enrollment records</p>
            </div>

            {{-- PENDING ENROLLMENTS --}}
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm min-w-0">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        ◷
                    </div>
                    <span class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                        Pending
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-4">Pending Enrollments</p>
                <h2 class="text-3xl font-bold text-slate-800 mt-1">
                    {{ number_format($pendingEnrollments) }}
                </h2>
                <p class="text-xs text-slate-400 mt-2">Awaiting approval</p>
            </div>
        </div>


        {{-- SECONDARY STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Successfully Enrolled</p>
                    <h2 class="text-2xl font-bold text-green-600 mt-1">
                        {{ number_format($enrolledCount) }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Enrollment status: Enrolled</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-green-600 text-xl">
                    ✓
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Dropped Enrollments</p>
                    <h2 class="text-2xl font-bold text-red-600 mt-1">
                        {{ number_format($droppedCount) }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Enrollment status: Dropped</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-red-600 text-xl">
                    ×
                </div>
            </div>

        </div>


        {{-- CHARTS SECTION --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

            {{-- ENROLLMENT BY SCHOOL YEAR --}}
            <div class="xl:col-span-2 bg-white border border-slate-200 rounded-xl p-6">

                <div class="mb-7">
                    <h3 class="font-bold text-slate-800">Enrollment Statistics</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Total enrollment records by academic year
                    </p>
                </div>

                @forelse($enrollmentBySchoolYear as $year)
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-slate-700">
                                {{ $year->school_year ?: 'Unspecified School Year' }}
                            </span>
                            <span class="text-sm font-semibold text-slate-800">
                                {{ number_format($year->total) }}
                            </span>
                        </div>

                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                            <div class="bg-indigo-600 h-3 rounded-full transition-all duration-500"
                                style="width: {{ ($year->total / $maxEnrollment) * 100 }}%">
                            </div>
                        </div>
                    </div>

                @empty
                    <div class="py-12 text-center">
                        <p class="text-sm text-slate-400">No enrollment statistics available yet.</p>
                    </div>
                @endforelse

            </div>


            {{-- ENROLLMENT STATUS --}}
            <div class="bg-white border border-slate-200 rounded-xl p-6">

                <h3 class="font-bold text-slate-800">Enrollment Status</h3>
                <p class="text-sm text-slate-500 mt-1">Distribution of enrollment records</p>

                @php
                    $enrolledPercentage = $totalEnrollments > 0 ? ($enrolledCount / $totalEnrollments) * 100 : 0;

                    $pendingPercentage = $totalEnrollments > 0 ? ($pendingEnrollments / $totalEnrollments) * 100 : 0;

                    $droppedPercentage = $totalEnrollments > 0 ? ($droppedCount / $totalEnrollments) * 100 : 0;
                @endphp

                <div class="flex justify-center my-8">
                    <div class="w-40 h-40 rounded-full flex items-center justify-center"
                        style="background: conic-gradient(
                        #16a34a 0% {{ $enrolledPercentage }}%,
                        #f59e0b {{ $enrolledPercentage }}% {{ $enrolledPercentage + $pendingPercentage }}%,
                        #ef4444 {{ $enrolledPercentage + $pendingPercentage }}% 100%
                    )">

                        <div class="w-28 h-28 bg-white rounded-full flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-slate-800">
                                {{ number_format($totalEnrollments) }}
                            </span>
                            <span class="text-xs text-slate-500">Enrollments</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-green-600"></span>
                            <span class="text-sm text-slate-600">Enrolled</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">
                            {{ number_format($enrolledPercentage, 1) }}%
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                            <span class="text-sm text-slate-600">Pending</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">
                            {{ number_format($pendingPercentage, 1) }}%
                        </span>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="text-sm text-slate-600">Dropped</span>
                        </div>
                        <span class="text-sm font-semibold text-slate-800">
                            {{ number_format($droppedPercentage, 1) }}%
                        </span>
                    </div>

                </div>

            </div>

        </div>


        {{-- STUDENTS BY YEAR LEVEL --}}
        <div class="bg-white border border-slate-200 rounded-xl p-6">

            <div class="mb-6">
                <h3 class="font-bold text-slate-800">Students by Year Level</h3>
                <p class="text-sm text-slate-500 mt-1">
                    Distribution of registered students across year levels
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                @forelse($studentsByYearLevel as $yearLevel)
                    @php
                        $studentPercentage = $totalStudents > 0 ? ($yearLevel->total / $totalStudents) * 100 : 0;
                    @endphp

                    <div class="border border-slate-100 bg-slate-50 rounded-xl p-4">

                        <p class="text-sm text-slate-500">
                            {{ $yearLevel->year_level ?: 'Unspecified' }}
                        </p>

                        <h3 class="text-2xl font-bold text-slate-800 mt-2">
                            {{ number_format($yearLevel->total) }}
                        </h3>

                        <div class="w-full h-2 bg-slate-200 rounded-full mt-4 overflow-hidden">
                            <div class="h-2 bg-indigo-500 rounded-full" style="width: {{ $studentPercentage }}%">
                            </div>
                        </div>

                        <p class="text-xs text-slate-400 mt-2">
                            {{ number_format($studentPercentage, 1) }}% of registered students
                        </p>

                    </div>

                @empty
                    <p class="text-sm text-slate-400">No student records available.</p>
                @endforelse

            </div>

        </div>


        {{-- RECENTLY REGISTERED STUDENTS --}}
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800">Recently Registered Students</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Latest student records added to the system
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Student ID</th>
                            <th class="px-6 py-4">Student Name</th>
                            <th class="px-6 py-4">Course</th>
                            <th class="px-6 py-4">Year Level</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($recentStudents as $student)
                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 font-medium text-indigo-600">
                                    {{ $student->id }}
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-800">
                                    {{ $student->first_name }}
                                    {{ $student->middle_name }}
                                    {{ $student->last_name }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $student->course }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $student->year_level }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-400">
                                    No registered students found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- RECENT ENROLLMENT RECORDS --}}
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Recent Enrollment Records</h3>
                <p class="text-sm text-slate-500 mt-1">
                    Latest student subject enrollment transactions
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Student</th>
                            <th class="px-6 py-4">Subject</th>
                            <th class="px-6 py-4">School Year</th>
                            <th class="px-6 py-4">Semester</th>
                            <th class="px-6 py-4">Enrollment Date</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($recentEnrollments as $enrollment)
                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 font-medium text-slate-800">
                                    {{ $enrollment->first_name }}
                                    {{ $enrollment->last_name }}
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-800">
                                        {{ $enrollment->subject_code }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $enrollment->subject_name }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $enrollment->school_year }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $enrollment->semester }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $enrollment->enrollment_date ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('M d, Y') : '—' }}
                                </td>

                                <td class="px-6 py-4">

                                    @if ($enrollment->status === 'Enrolled')
                                        <span
                                            class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                            Enrolled
                                        </span>
                                    @elseif($enrollment->status === 'Pending')
                                        <span
                                            class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                            Pending
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                            Dropped
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                    No enrollment records found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection

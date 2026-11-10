@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')




<div class="space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
            <p class="text-sm text-slate-500 mt-1">
                Welcome to the Student Information Management System.
            </p>
        </div>

        <div class="flex gap-2">
            <button class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                Export Report
            </button>

            <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700">
                + Add Student
            </button>
        </div>
    </div>


    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <!-- Total Students -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                    ♙
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                    +12.5%
                </span>
            </div>

            <p class="text-sm text-slate-500 mt-4">Total Students</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-1">2,450</h2>
            <p class="text-xs text-slate-400 mt-2">Compared to last semester</p>
        </div>

        <!-- Enrolled Students -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-lg bg-green-50 text-green-600 flex items-center justify-center text-xl">
                    ✓
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                    +8.2%
                </span>
            </div>

            <p class="text-sm text-slate-500 mt-4">Currently Enrolled</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-1">2,180</h2>
            <p class="text-xs text-slate-400 mt-2">Active students this semester</p>
        </div>

        <!-- Pending Enrollment -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                    ◷
                </div>
                <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                    Pending
                </span>
            </div>

            <p class="text-sm text-slate-500 mt-4">Pending Enrollment</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-1">125</h2>
            <p class="text-xs text-slate-400 mt-2">Awaiting approval</p>
        </div>

        <!-- Total Courses -->
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                    ▤
                </div>
                <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded-full">
                    Academic
                </span>
            </div>

            <p class="text-sm text-slate-500 mt-4">Total Courses</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-1">18</h2>
            <p class="text-xs text-slate-400 mt-2">Available academic programs</p>
        </div>

    </div>


    <!-- Charts and Enrollment Overview -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

        <!-- Enrollment Chart -->
        <div class="xl:col-span-2 bg-white rounded-xl border border-slate-200 p-6">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h3 class="font-bold text-slate-800">Student Enrollment</h3>
                    <p class="text-sm text-slate-500 mt-1">Enrollment overview for this academic year</p>
                </div>

                <select class="border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-600">
                    <option>Academic Year 2026-2027</option>
                    <option>Academic Year 2025-2026</option>
                </select>
            </div>

            <div class="flex items-end justify-between h-56 gap-3 px-2 border-b border-slate-200">

                <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-xs text-slate-500">320</span>
                    <div class="w-full max-w-12 bg-indigo-200 rounded-t-md" style="height:45%"></div>
                    <span class="text-xs text-slate-500">Jan</span>
                </div>

                <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-xs text-slate-500">410</span>
                    <div class="w-full max-w-12 bg-indigo-300 rounded-t-md" style="height:58%"></div>
                    <span class="text-xs text-slate-500">Feb</span>
                </div>

                <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-xs text-slate-500">380</span>
                    <div class="w-full max-w-12 bg-indigo-400 rounded-t-md" style="height:53%"></div>
                    <span class="text-xs text-slate-500">Mar</span>
                </div>

                <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-xs text-slate-500">520</span>
                    <div class="w-full max-w-12 bg-indigo-500 rounded-t-md" style="height:73%"></div>
                    <span class="text-xs text-slate-500">Apr</span>
                </div>

                <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-xs text-slate-500">460</span>
                    <div class="w-full max-w-12 bg-indigo-400 rounded-t-md" style="height:65%"></div>
                    <span class="text-xs text-slate-500">May</span>
                </div>

                <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                    <span class="text-xs text-slate-500">610</span>
                    <div class="w-full max-w-12 bg-indigo-600 rounded-t-md" style="height:86%"></div>
                    <span class="text-xs text-slate-500">Jun</span>
                </div>

            </div>

            <div class="flex items-center gap-2 mt-5">
                <span class="w-3 h-3 rounded-sm bg-indigo-500"></span>
                <span class="text-xs text-slate-500">Number of enrolled students</span>
            </div>

        </div>


        <!-- Enrollment Status -->
        <div class="bg-white rounded-xl border border-slate-200 p-6">

            <h3 class="font-bold text-slate-800">Enrollment Status</h3>
            <p class="text-sm text-slate-500 mt-1">Current student distribution</p>

            <div class="flex justify-center my-7">
                <div class="w-40 h-40 rounded-full flex items-center justify-center"
                    style="background: conic-gradient(#4f46e5 0% 75%, #f59e0b 75% 85%, #e2e8f0 85% 100%)">

                    <div class="w-28 h-28 bg-white rounded-full flex flex-col items-center justify-center">
                        <span class="text-3xl font-bold text-slate-800">2,450</span>
                        <span class="text-xs text-slate-500">Total Students</span>
                    </div>

                </div>
            </div>

            <div class="space-y-4">

                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-indigo-600 rounded-full"></span>
                        <span class="text-sm text-slate-600">Enrolled</span>
                    </div>
                    <span class="text-sm font-semibold text-slate-800">75%</span>
                </div>

                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-amber-500 rounded-full"></span>
                        <span class="text-sm text-slate-600">Pending</span>
                    </div>
                    <span class="text-sm font-semibold text-slate-800">10%</span>
                </div>

                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-slate-200 rounded-full"></span>
                        <span class="text-sm text-slate-600">Inactive</span>
                    </div>
                    <span class="text-sm font-semibold text-slate-800">15%</span>
                </div>

            </div>

        </div>

    </div>


    <!-- Recent Students -->
    <div class="bg-white rounded-xl border border-slate-200">

        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200">
            <div>
                <h3 class="font-bold text-slate-800">Recently Registered Students</h3>
                <p class="text-sm text-slate-500 mt-1">Latest student registration records</p>
            </div>

            <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                View All Students →
            </a>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Student ID</th>
                        <th class="px-6 py-4">Student Name</th>
                        <th class="px-6 py-4">Course</th>
                        <th class="px-6 py-4">Year Level</th>
                        <th class="px-6 py-4">Date Registered</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium text-indigo-600">2026-0001</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Juan Dela Cruz</td>
                        <td class="px-6 py-4 text-slate-600">BS Information Technology</td>
                        <td class="px-6 py-4 text-slate-600">1st Year</td>
                        <td class="px-6 py-4 text-slate-600">Nov 10, 2026</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">Enrolled</span>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium text-indigo-600">2026-0002</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Maria Santos</td>
                        <td class="px-6 py-4 text-slate-600">BS Computer Science</td>
                        <td class="px-6 py-4 text-slate-600">2nd Year</td>
                        <td class="px-6 py-4 text-slate-600">Nov 09, 2026</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">Enrolled</span>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium text-indigo-600">2026-0003</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Pedro Garcia</td>
                        <td class="px-6 py-4 text-slate-600">BS Information Technology</td>
                        <td class="px-6 py-4 text-slate-600">1st Year</td>
                        <td class="px-6 py-4 text-slate-600">Nov 08, 2026</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">Pending</span>
                        </td>
                    </tr>

                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium text-indigo-600">2026-0004</td>
                        <td class="px-6 py-4 font-medium text-slate-800">Ana Reyes</td>
                        <td class="px-6 py-4 text-slate-600">BS Education</td>
                        <td class="px-6 py-4 text-slate-600">3rd Year</td>
                        <td class="px-6 py-4 text-slate-600">Nov 07, 2026</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">Enrolled</span>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')


<div class="space-y-6">

    {{-- Page Heading --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Dashboard
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Welcome to the Student Information Management System.
        </p>
    </div>

    {{-- Test Content --}}
    
<div class="w-full space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Student Information
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Manage and view registered student records.
            </p>
        </div>

        <button class="px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
            + Add Student
        </button>
    </div>

    <!-- Search and Filters -->
    <div class="flex flex-col sm:flex-row gap-3">
        <input
            type="text"
            placeholder="Search student..."
            class="w-full sm:max-w-sm px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
        />

        <select class="px-4 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-600">
            <option>All Courses</option>
            <option>BS Information Technology</option>
            <option>BS Computer Science</option>
            <option>BS Education</option>
        </select>

        <select class="px-4 py-2.5 border border-slate-300 rounded-lg text-sm text-slate-600">
            <option>All Year Levels</option>
            <option>1st Year</option>
            <option>2nd Year</option>
            <option>3rd Year</option>
            <option>4th Year</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left whitespace-nowrap">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Student ID</th>
                        <th class="px-6 py-4 font-semibold">Full Name</th>
                        <th class="px-6 py-4 font-semibold">Email Address</th>
                        <th class="px-6 py-4 font-semibold">Course</th>
                        <th class="px-6 py-4 font-semibold">Year Level</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700">

                    @foreach ($students as $key => $value)
                     <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-medium">{{ $value->id }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900">{{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}</td>
                        <td class="px-6 py-4">{{ $value->email }}</td>
                        <td class="px-6 py-4">{{ $value->course }}</td>
                        <td class="px-6 py-4">{{ $value->year_level }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-medium">Active</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button class="text-indigo-600 hover:text-indigo-800 font-medium">View</button>
                            <button class="text-slate-500 hover:text-slate-800 font-medium ml-3">Edit</button>
                        </td>
                    </tr>
                        
                    @endforeach
                   


                </tbody>
            </table>
        </div>

        <!-- Footer / Pagination -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-3 px-6 py-4 border-t border-slate-200">
            <p class="text-sm text-slate-500">
                Showing <span class="font-medium text-slate-700">1–5</span> of
                <span class="font-medium text-slate-700">125</span> students
            </p>

            <div class="flex gap-2">
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-500 hover:bg-slate-50">
                    Previous
                </button>
                <button class="px-3 py-2 bg-indigo-600 text-white rounded-lg text-sm">
                    1
                </button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-50">
                    2
                </button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-50">
                    3
                </button>
                <button class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-500 hover:bg-slate-50">
                    Next
                </button>
            </div>
        </div>
    </div>
</div>


    {{-- Actual Page Content --}}
    {{-- {{ $slot }} --}}

</div>
@endsection
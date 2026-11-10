@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="p-6 space-y-6">

        <h1 class="text-2xl font-bold text-slate-800">
            Dashboard
        </h1>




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

                <button type="button" id="addStudentBtn"
                    class="px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
                    + Add Student
                </button>
            </div>

            <!-- Search and Filters -->
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" placeholder="Search student..."
                    class="w-full sm:max-w-sm px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none" />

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
                                    <td class="px-6 py-4 font-medium text-slate-900">{{ $value->first_name }}
                                        {{ $value->middle_name }} {{ $value->last_name }}</td>
                                    <td class="px-6 py-4">{{ $value->email }}</td>
                                    <td class="px-6 py-4">{{ $value->course }}</td>
                                    <td class="px-6 py-4">{{ $value->year_level }}</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-medium">Active</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <button class="text-indigo-600 hover:text-indigo-800 font-medium">Edit</button>
                                        <button class="text-slate-500 hover:text-slate-800 font-medium ml-3">Delete</button>
                                    </td>
                                </tr>
                            @endforeach



                        </tbody>
                    </table>
                </div>

                <!-- Footer / Pagination -->
                <div
                    class="flex flex-col sm:flex-row justify-between items-center gap-3 px-6 py-4 border-t border-slate-200">
                    <p class="text-sm text-slate-500">
                        Showing <span class="font-medium text-slate-700">1–5</span> of
                        <span class="font-medium text-slate-700">125</span> students
                    </p>

                    <div class="flex gap-2">
                        <button
                            class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-500 hover:bg-slate-50">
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
                        <button
                            class="px-3 py-2 border border-slate-300 rounded-lg text-sm text-slate-500 hover:bg-slate-50">
                            Next
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Background -->
            {{-- Actual Page Content --}}
            {{-- {{ $slot }} --}}

        </div>
        
<div id="studentModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/20 p-4">

    <!-- Modal Content -->
    <div class="bg-white w-[500px] max-w-[95vw] max-h-[90vh] overflow-y-auto rounded-xl shadow-xl">

        <!-- Modal Header -->
        <div class="flex justify-between items-center px-5 py-4 border-b">

            <h2 class="text-lg font-bold text-slate-800">
                Add Student
            </h2>

            <button id="closeModalBtn" type="button"
                class="text-2xl text-slate-500 hover:text-red-500">
                &times;
            </button>

        </div>

        <!-- Student Form -->
        <form action="{{ route('students.store') }}" method="POST">

            @csrf

            <!-- Modal Body -->
            <div class="p-5">

                <p class="text-sm text-slate-500 mb-4">
                    Enter student information.
                </p>

                <div class="space-y-3">

                    <div>
                        <label class="block text-sm font-medium mb-1">First Name</label>
                        <input type="text" name="first_name"
                            value="{{ old('first_name') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter first name" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Middle Name</label>
                        <input type="text" name="middle_name"
                            value="{{ old('middle_name') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter middle name">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Last Name</label>
                        <input type="text" name="last_name"
                            value="{{ old('last_name') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter last name" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Course</label>
                        <input type="text" name="course"
                            value="{{ old('course') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter course" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Year Level</label>
                        <input type="text" name="year_level"
                            value="{{ old('year_level') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter year level" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Address</label>
                        <input type="text" name="address"
                            value="{{ old('address') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter address" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter email address" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Phone</label>
                        <input type="text" name="phone"
                            value="{{ old('phone') }}"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            placeholder="Enter phone number" required>
                    </div>

                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end gap-2 px-5 py-4 border-t bg-slate-50 rounded-b-xl">

                <button id="cancelModalBtn" type="button"
                    class="px-3 py-2 border rounded-lg text-sm hover:bg-slate-100">
                    Cancel
                </button>

                <button type="submit"
                    class="px-3 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
                    Save Student
                </button>

            </div>

        </form>

    </div>
</div>



    </div>

    <script>
        // Get HTML elements
        const addStudentBtn = document.getElementById('addStudentBtn');
        const studentModal = document.getElementById('studentModal');

        const closeModalBtn = document.getElementById('closeModalBtn');
        const cancelModalBtn = document.getElementById('cancelModalBtn');


        // OPEN MODAL
        addStudentBtn.addEventListener('click', function() {

            studentModal.classList.remove('hidden');
            studentModal.classList.add('flex');

        });


        // CLOSE MODAL
        closeModalBtn.addEventListener('click', function() {

            studentModal.classList.add('hidden');
            studentModal.classList.remove('flex');

        });


        // CANCEL BUTTON
        cancelModalBtn.addEventListener('click', function() {

            studentModal.classList.add('hidden');
            studentModal.classList.remove('flex');

        });
    </script>

@endsection

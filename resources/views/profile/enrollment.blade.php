
@extends('layouts.app')

@section('content')

<div class="p-6 space-y-6">

    <h1 class="text-2xl font-bold text-slate-800">
        Enrollment
    </h1>

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Enrollment Information
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Manage and view enrollment records.
            </p>
        </div>

        <button type="button" id="addEnrollmentBtn"
            class="px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
            + Enroll Student
        </button>

    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="p-3 bg-red-100 text-red-700 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Enrollment Table -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left whitespace-nowrap">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">

                    <tr>
                        <th class="px-6 py-4 font-semibold">Subject Code</th>
                        <th class="px-6 py-4 font-semibold">Subject Name</th>
                        <th class="px-6 py-4 font-semibold">Full Name</th>
                        <th class="px-6 py-4 font-semibold">Units</th>
                        <th class="px-6 py-4 font-semibold">Email Address</th>
                        <th class="px-6 py-4 font-semibold">Course</th>
                        <th class="px-6 py-4 font-semibold">Year Level</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Action</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-700">

                    @forelse ($enrollments as $value)

                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4">
                                {{ $value->subject_code ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $value->subject_name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ $value->first_name }}
                                {{ $value->middle_name }}
                                {{ $value->last_name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $value->units ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $value->email }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $value->course }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $value->year_level }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $value->status }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-center">

                                <!-- Edit Button -->
                                <button type="button"
                                    class="editEnrollmentBtn text-indigo-600 hover:text-indigo-800 font-medium"

                                    data-id="{{ $value->id }}"
                                    data-student-id="{{ $value->student_id }}"
                                    data-subject-id="{{ $value->subject_id }}"
                                    data-enrollment-date="{{ $value->enrollment_date }}"
                                    data-school-year="{{ $value->school_year }}"
                                    data-semester="{{ $value->semester }}"
                                    data-status="{{ $value->status }}">

                                    Edit

                                </button>

                                <!-- Delete Button -->
                                <button type="button"
                                    class="text-red-500 hover:text-red-700 font-medium ml-3"
                                    onclick="confirmDelete('{{ route('enrollments.destroy', $value->id) }}')">

                                    Delete

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-slate-500">
                                No enrollment records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Table Footer -->
        <div class="px-6 py-4 border-t border-slate-200 text-sm text-slate-500">

            Total Enrollment Records:
            <span class="font-semibold text-slate-700">
                {{ $enrollments->count() }}
            </span>

        </div>

    </div>

</div>


<!-- ===================================== -->
<!-- ADD / EDIT ENROLLMENT MODAL -->
<!-- ===================================== -->

<div id="enrollmentModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 p-4">

    <div class="bg-white w-[500px] max-w-[95vw] max-h-[90vh] overflow-y-auto rounded-xl shadow-xl">

        <!-- Modal Header -->
        <div class="flex justify-between items-center px-5 py-4 border-b">

            <h2 id="modalTitle" class="text-lg font-bold text-slate-800">
                Enroll Student
            </h2>

            <button id="closeModalBtn" type="button"
                class="text-2xl text-slate-500 hover:text-red-500">
                &times;
            </button>

        </div>

        <!-- Enrollment Form -->
        <form id="enrollmentForm"
            action="{{ route('enrollments.store') }}"
            method="POST">

            @csrf

            <input type="hidden" id="formMethod" name="_method" value="POST">

            <div class="p-5 space-y-4">

                <p class="text-sm text-slate-500">
                    Enter the enrollment information.
                </p>

                <!-- Student Dropdown -->
                <div>

                    <label for="student_id"
                        class="block text-sm font-medium text-slate-700 mb-1">

                        Student Name

                    </label>

                    <select name="student_id" id="student_id"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                        required>

                        <option value="">Select Student</option>

                        @foreach ($students as $student)

                            <option value="{{ $student->id }}">

                                {{ $student->first_name }}
                                {{ $student->middle_name }}
                                {{ $student->last_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Subject Dropdown -->
                <div>

                    <label for="subject_id"
                        class="block text-sm font-medium text-slate-700 mb-1">

                        Subject

                    </label>

                    <select name="subject_id" id="subject_id"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500"
                        required>

                        <option value="">Select Subject</option>

                        @foreach ($subjects as $subject)

                            <option value="{{ $subject->id }}">

                                {{ $subject->subject_code }} -
                                {{ $subject->subject_name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Enrollment Date -->
                <div>

                    <label for="enrollment_date"
                        class="block text-sm font-medium text-slate-700 mb-1">

                        Enrollment Date

                    </label>

                    <input type="date"
                        name="enrollment_date"
                        id="enrollment_date"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                        required>

                </div>

                <!-- School Year -->
                <div>

                    <label for="school_year"
                        class="block text-sm font-medium text-slate-700 mb-1">

                        School Year

                    </label>

                    <input type="text"
                        name="school_year"
                        id="school_year"
                        placeholder="2026-2027"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                        required>

                </div>

                <!-- Semester -->
                <div>

                    <label for="semester"
                        class="block text-sm font-medium text-slate-700 mb-1">

                        Semester

                    </label>

                    <select name="semester" id="semester"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                        required>

                        <option value="">Select Semester</option>
                        <option value="1st Semester">1st Semester</option>
                        <option value="2nd Semester">2nd Semester</option>
                        <option value="Summer">Summer</option>

                    </select>

                </div>

                <!-- Status -->
                <div>

                    <label for="status"
                        class="block text-sm font-medium text-slate-700 mb-1">

                        Status

                    </label>

                    <select name="status" id="status"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                        required>

                        <option value="Enrolled">Enrolled</option>
                        <option value="Pending">Pending</option>
                        <option value="Dropped">Dropped</option>

                    </select>

                </div>

            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end gap-2 px-5 py-4 border-t bg-slate-50 rounded-b-xl">

                <button id="cancelModalBtn"
                    type="button"
                    class="px-3 py-2 border border-slate-300 rounded-lg text-sm hover:bg-slate-100">

                    Cancel

                </button>

                <button id="submitBtn"
                    type="submit"
                    class="px-3 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">

                    Save Enrollment

                </button>

            </div>

        </form>

    </div>

</div>


<!-- ===================================== -->
<!-- DELETE CONFIRMATION MODAL -->
<!-- ===================================== -->

<div id="deleteModal"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-[10000] p-4">

    <div class="bg-white w-full max-w-sm rounded-lg shadow-lg p-6">

        <h2 class="text-lg font-bold text-gray-800 mb-2">
            Confirm Delete
        </h2>

        <p class="text-sm text-gray-600 mb-6">
            Are you sure you want to delete this Enrollment record?
            This action cannot be undone.
        </p>

        <div class="flex justify-end gap-3">

            <button type="button"
                onclick="closeDeleteModal()"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">

                Cancel

            </button>

            <form id="deleteForm" method="POST">

                @csrf
                @method('DELETE')

                <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">

                    Yes, Delete

                </button>

            </form>

        </div>

    </div>

</div>


<!-- ===================================== -->
<!-- JAVASCRIPT -->
<!-- ===================================== -->

<script>

    // ELEMENT REFERENCES
    const addEnrollmentBtn = document.getElementById('addEnrollmentBtn');
    const enrollmentModal = document.getElementById('enrollmentModal');

    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelModalBtn = document.getElementById('cancelModalBtn');

    const enrollmentForm = document.getElementById('enrollmentForm');
    const formMethod = document.getElementById('formMethod');

    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');


    // =====================================
    // ADD ENROLLMENT
    // =====================================

    addEnrollmentBtn.addEventListener('click', function() {

        enrollmentForm.reset();

        enrollmentForm.action = "{{ route('enrollments.store') }}";

        formMethod.value = 'POST';

        modalTitle.textContent = 'Add Enrollment';

        submitBtn.textContent = 'Save Enrollment';

        enrollmentModal.classList.remove('hidden');
        enrollmentModal.classList.add('flex');

    });


    // =====================================
    // EDIT ENROLLMENT
    // =====================================

    const editButtons = document.querySelectorAll('.editEnrollmentBtn');

    editButtons.forEach(function(button) {

        button.addEventListener('click', function() {

            const id = this.dataset.id;

            // Select the correct student name
            document.getElementById('student_id').value =
                this.dataset.studentId;

            // Select the correct subject name
            document.getElementById('subject_id').value =
                this.dataset.subjectId;

            // Populate other enrollment information
            document.getElementById('enrollment_date').value =
                this.dataset.enrollmentDate;

            document.getElementById('school_year').value =
                this.dataset.schoolYear;

            document.getElementById('semester').value =
                this.dataset.semester;

            document.getElementById('status').value =
                this.dataset.status;


            // Change form action to update route
            enrollmentForm.action = `/enrollments/${id}`;

            formMethod.value = 'PUT';

            modalTitle.textContent = 'Edit Enrollment';

            submitBtn.textContent = 'Update Enrollment';


            // Show modal
            enrollmentModal.classList.remove('hidden');
            enrollmentModal.classList.add('flex');

        });

    });


    // =====================================
    // CLOSE ENROLLMENT MODAL
    // =====================================

    function closeEnrollmentModal() {

        enrollmentModal.classList.add('hidden');
        enrollmentModal.classList.remove('flex');

    }

    closeModalBtn.addEventListener('click', function() {

        closeEnrollmentModal();

    });

    cancelModalBtn.addEventListener('click', function() {

        closeEnrollmentModal();

    });


    // =====================================
    // DELETE ENROLLMENT
    // =====================================

    function confirmDelete(deleteUrl) {

        document.getElementById('deleteForm').action = deleteUrl;

        const deleteModal = document.getElementById('deleteModal');

        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');

    }


    // =====================================
    // CLOSE DELETE MODAL
    // =====================================

    function closeDeleteModal() {

        const deleteModal = document.getElementById('deleteModal');

        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');

    }

</script>

@endsection

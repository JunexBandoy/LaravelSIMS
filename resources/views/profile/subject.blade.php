@extends('layouts.app')


@section('content')
    <div class="p-6 space-y-6">

        <h1 class="text-2xl font-bold text-slate-800">
            Subjects
        </h1>




        {{-- Test Content --}}

        <div class="w-full space-y-6">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        Subjects Information
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Manage and view Subjects records.
                    </p>
                </div>

                <button type="button" id="addSubjectBtn"
                    class="px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
                    + Add Subject
                </button>
            </div>



            <!-- Table -->
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left whitespace-nowrap">

                        <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Subject Code</th>
                                <th class="px-6 py-4 font-semibold">Subject Name</th>
                                <th class="px-6 py-4 font-semibold">Description</th>
                                <th class="px-6 py-4 font-semibold">Units</th>
                                <th class="px-6 py-4 font-semibold">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-slate-700">

                            @foreach ($subjects as $key => $value)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        {{ $value->subject_code ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $value->subject_name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4">{{ $value->description ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ $value->units ?? 'N/A' }}</td>

                                    {{-- Subject Information --}}



                                    <td class="px-6 py-4 text-center">

                                        <!-- Edit Enrollment -->
                                        <button type="button"
                                            class="editSubjectBtn text-indigo-600 hover:text-indigo-800 font-medium"
                                            data-id="{{ $value->id }}" data-subject-code="{{ $value->subject_code }}"
                                            data-subject-name="{{ $value->subject_name }}"
                                            data-description="{{ $value->description }}" data-units="{{ $value->units }}">
                                            Edit
                                        </button>

                                        <!-- Delete Enrollment -->
                                        <!-- Delete Subject -->
                                        <button type="button" class="text-red-500 hover:text-red-700 font-medium ml-3"
                                            onclick="confirmDelete('{{ route('subjects.destroy', $value->id) }}')">

                                            Delete
                                        </button>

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

        </div>


        <!-- Enrollment Modal -->
        <!-- Subject Modal -->
        <div id="subjectModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/20 p-4">

            <div class="bg-white w-[500px] max-w-[95vw] max-h-[90vh] overflow-y-auto rounded-xl shadow-xl">

                <!-- Modal Header -->
                <div class="flex justify-between items-center px-5 py-4 border-b">

                    <h2 id="modalTitle" class="text-lg font-bold text-slate-800">
                        Add Subject
                    </h2>

                    <button id="closeModalBtn" type="button" class="text-2xl text-slate-500 hover:text-red-500">
                        &times;
                    </button>

                </div>

                <!-- Subject Form -->
                <form id="subjectForm" action="{{ route('subjects.store') }}" method="POST">

                    @csrf

                    <input type="hidden" id="formMethod" name="_method" value="POST">

                    <!-- Modal Body -->
                    <div class="p-5 space-y-3">

                        <p class="text-sm text-slate-500 mb-4">
                            Enter the subject information.
                        </p>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Subject Code
                            </label>

                            <input type="text" name="subject_code" id="subject_code"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" placeholder="e.g. IT101"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Subject Name
                            </label>

                            <input type="text" name="subject_name" id="subject_name"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                                placeholder="Enter subject name" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Description
                            </label>

                            <textarea name="description" id="description" rows="3"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" placeholder="Enter subject description"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">
                                Units
                            </label>

                            <input type="number" name="units" id="units" min="1"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                                placeholder="Enter units" required>
                        </div>

                    </div>

                    <!-- Modal Footer -->
                    <div class="flex justify-end gap-2 px-5 py-4 border-t bg-slate-50 rounded-b-xl">

                        <button id="cancelModalBtn" type="button"
                            class="px-3 py-2 border rounded-lg text-sm hover:bg-slate-100">
                            Cancel
                        </button>

                        <button id="submitBtn" type="submit"
                            class="px-3 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
                            Save Subject
                        </button>

                    </div>

                </form>

            </div>
        </div>



        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

            <div class="bg-white w-full max-w-sm rounded-lg shadow-lg p-6">

                <h2 class="text-lg font-bold text-gray-800 mb-2">
                    Confirm Delete
                </h2>

                <p class="text-sm text-gray-600 mb-6">
                    Are you sure you want to delete this subject?
                    This action cannot be undone.
                </p>

                <div class="flex justify-end gap-3">

                    <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                        Cancel
                    </button>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Yes, Delete
                        </button>
                    </form>

                </div>
            </div>
        </div>



    </div>

    <script>
        // ELEMENTS
        const addSubjectBtn = document.getElementById('addSubjectBtn');
        const subjectModal = document.getElementById('subjectModal');

        const closeModalBtn = document.getElementById('closeModalBtn');
        const cancelModalBtn = document.getElementById('cancelModalBtn');

        const subjectForm = document.getElementById('subjectForm');
        const formMethod = document.getElementById('formMethod');

        const modalTitle = document.getElementById('modalTitle');
        const submitBtn = document.getElementById('submitBtn');


        // ADD SUBJECT
        addSubjectBtn.addEventListener('click', function() {

            subjectForm.reset();

            subjectForm.action = "{{ route('subjects.store') }}";
            formMethod.value = 'POST';

            modalTitle.textContent = 'Add Subject';
            submitBtn.textContent = 'Save Subject';

            subjectModal.classList.remove('hidden');
            subjectModal.classList.add('flex');

        });


        // EDIT SUBJECT
        const editButtons = document.querySelectorAll('.editSubjectBtn');

        editButtons.forEach(function(button) {

            button.addEventListener('click', function() {

                const id = this.dataset.id;

                document.getElementById('subject_code').value = this.dataset.subjectCode;
                document.getElementById('subject_name').value = this.dataset.subjectName;
                document.getElementById('description').value = this.dataset.description || '';
                document.getElementById('units').value = this.dataset.units;

                subjectForm.action = `/subjects/${id}`;
                formMethod.value = 'PUT';

                modalTitle.textContent = 'Edit Subject';
                submitBtn.textContent = 'Update Subject';

                subjectModal.classList.remove('hidden');
                subjectModal.classList.add('flex');

            });

        });


        // CLOSE SUBJECT MODAL
        function closeSubjectModal() {

            subjectModal.classList.add('hidden');
            subjectModal.classList.remove('flex');

        }

        closeModalBtn.addEventListener('click', closeSubjectModal);
        cancelModalBtn.addEventListener('click', closeSubjectModal);


        // DELETE SUBJECT
        function confirmDelete(deleteUrl) {

            document.getElementById('deleteForm').action = deleteUrl;

            const deleteModal = document.getElementById('deleteModal');

            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');

        }


        // CLOSE DELETE MODAL
        function closeDeleteModal() {

            const deleteModal = document.getElementById('deleteModal');

            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');

        }
    </script>
@endsection

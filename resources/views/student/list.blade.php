@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Search students and move through the pages.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Create Student
        </a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Phone</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body" class="divide-y divide-gray-200">
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3">
        <button type="button" id="student-previous" disabled class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>
        <button type="button" id="student-next" class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        const studentDataUrl = @json(route('students.data'));
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage >= lastStudentPage) {
                return;
            }

            loadStudents(currentStudentPage + 1);
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage <= 1) {
                return;
            }

            loadStudents(currentStudentPage - 1);
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ search, page });

            try {
                const response = await fetch(`${studentDataUrl}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    document.querySelector('#student-table-body').innerHTML =
                        '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Could not load students.</td></tr>';
                    return;
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Could not load students.</td></tr>';
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            return data.students.map(function (student) {
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${student.name}</td>
                        <td class="px-4 py-3">${student.email}</td>
                        <td class="whitespace-nowrap px-4 py-3">${student.phone}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="/students/${student.id}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                                <a href="/students/${student.id}/edit" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }
    </script>
@endsection

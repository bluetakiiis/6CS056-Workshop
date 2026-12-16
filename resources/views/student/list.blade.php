<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">
                Browse, search and manage student records.
            </p>
        </div>

        <a
            href="{{ route('students.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
            Add Student
        </a>
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">
                Search Students
            </label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 md:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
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
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div
            id="student-pagination"
            class="flex items-center justify-between gap-3 border-t border-gray-200 px-4 py-3"
        >
            <button
                type="button"
                id="student-previous"
                class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50"
                disabled
            >
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-600">Page 1</span>

            <button
                type="button"
                id="student-next"
                class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Next
            </button>
        </div>
    </div>

    @push('scripts')
    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearch = document.querySelector('#student-search');

        const BTN_VIEW = 'inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500';
        const BTN_EDIT = 'inline-flex items-center justify-center rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500';

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function messageRow(message) {
            return `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">${message}</td></tr>`;
        }

        async function loadStudents(page = 1) {
            const search = studentSearch.value.trim();
            const params = new URLSearchParams({ search: search, page: page });

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentTableBody.innerHTML = messageRow('Something went wrong. Please try again.');
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return messageRow('No students found.');
            }

            let studentTableRows = '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2 whitespace-nowrap">
                                <a href="/students/${student.id}" class="${BTN_VIEW}">View</a>
                                <a href="/students/${student.id}/edit" class="${BTN_EDIT}">Edit</a>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
    @endpush
</x-layouts.app>
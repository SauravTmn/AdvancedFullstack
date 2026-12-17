<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Manage the students enrolled at the institute.</p>
        </div>

        <a href="{{ route('students.create') }}" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Student</a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="block w-full max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
        >
    </div>

    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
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
    </div>

    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3 text-sm">
        <button
            type="button"
            id="student-previous"
            disabled
            class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Previous
        </button>
        <span id="student-page" class="text-gray-600">
            Page 1
        </span>
        <button
            type="button"
            id="student-next"
            class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
        >
            Next
        </button>
    </div>

    <script>
        const studentDataUrl = "{{ route('students.data') }}";

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">${student.id}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">${student.name}</td>
                        <td class="px-4 py-3">${student.email}</td>
                        <td class="px-4 py-3 whitespace-nowrap">${student.phone}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="/students/${student.id}" class="mr-3 text-sm font-medium text-blue-600 hover:underline">View</a>
                            <a href="/students/${student.id}/edit" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton =
                document.querySelector("#student-previous");

            const nextButton =
                document.querySelector("#student-next");

            const pageLabel =
                document.querySelector("#student-page");

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector("#student-search").value.trim();

            const params = new URLSearchParams({ search, page });
            const url = `${studentDataUrl}?${params.toString()}`;

            // Abort the previous request.
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController.
            studentController = new AbortController();

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();

                document.querySelector("#student-table-body").innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === "AbortError") {
                    return;
                }

                document.querySelector("#student-table-body").innerHTML =
                    '<tr><td colspan="5" class="px-4 py-3 text-center text-red-600">Unable to load students. Please try again.</td></tr>';
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            loadStudents(1);
        });

        document
            .querySelector("#student-next")
            .addEventListener("click", function () {
                if (currentStudentPage >= lastStudentPage) {
                    return;
                }

                loadStudents(currentStudentPage + 1);
            });

        document
            .querySelector("#student-previous")
            .addEventListener("click", function () {
                if (currentStudentPage <= 1) {
                    return;
                }

                loadStudents(currentStudentPage - 1);
            });

        document
            .querySelector("#student-search")
            .addEventListener("input", function () {
                // Cancel the previous timeout.
                clearTimeout(studentSearchTimeout);

                // Start a new timeout.
                studentSearchTimeout = setTimeout(function () {
                    // Load page 1 after the timeout.
                    loadStudents(1);
                }, 300);
            });
    </script>
</x-layouts.app>

<x-layouts.app title="Students">
    <h1>Students</h1>

    <p>
        <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    </p>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>
        <span id="student-page">
            Page 1
        </span>
        <button
            type="button"
            id="student-next"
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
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
                    '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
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

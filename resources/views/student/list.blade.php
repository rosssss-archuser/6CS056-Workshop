@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div>
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>

    <table border="1" cellpadding="10">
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
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let searchController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(data) {
            const prevBtn = document.querySelector('#student-previous');
            const nextBtn = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            prevBtn.disabled = data.current_page <= 1;
            nextBtn.disabled = data.current_page >= data.last_page;
            pageLabel.textContent = `Page ${data.current_page}`;
        }

        async function loadStudents(page = 1) {
            if (searchController) {
                searchController.abort();
            }

            searchController = new AbortController();
            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({
                page: String(page),
                search,
            });

            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    signal: searchController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(data);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
                console.error(error);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);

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

            document.querySelector('#student-search').addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => loadStudents(1), 250);
            });
        });
    </script>
@endsection

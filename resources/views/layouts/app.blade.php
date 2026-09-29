<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Management</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-slate-100 text-slate-800">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <header class="mb-8 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold">Student Management</h1>
                </div>
                <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                    Add Student
                </a>
            </header>

            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </body>
</html>

@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="rounded-lg bg-white p-6 shadow">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-white transition hover:bg-blue-700">
                Create Course
            </a>
        </div>

        @if ($courses->isEmpty())
            <p class="text-slate-500">No courses found.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border border-slate-200 text-left">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Duration</th>
                            <th class="px-4 py-3 font-semibold">Fee</th>
                            <th class="px-4 py-3 font-semibold">Difficulty</th>
                            <th class="px-4 py-3 font-semibold">Active</th>
                            <th class="px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr class="border-t border-slate-200 hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:underline">Edit</a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

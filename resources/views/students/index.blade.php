@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">Courses</h2>
            <a href="{{ route('courses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Create Course
            </a>
        </div>

        @if ($courses->isEmpty())
            <p class="text-slate-500">No courses found.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border border-slate-200">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr class="border-t border-slate-200">
                                <td class="px-4 py-3">{{ $course->name }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:underline">Edit</a>
                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Are you sure?');">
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
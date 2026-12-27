@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Edit Course</h1>

        @include('partials.errors')

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('courses.update', $course) }}" method="POST" class="flex flex-col gap-5">
                @csrf
                @method('PUT')

                <x-form-input name="name" label="Name" :value="old('name', $course->name)" />
                <x-form-textarea name="description" label="Description" :value="old('description', $course->description)" />
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <x-form-input name="duration" label="Duration" type="number" :value="old('duration', $course->duration)" min="1" />
                    <x-form-input name="fee" label="Fee" type="number" :value="old('fee', $course->fee)" step="0.01" min="0" />
                </div>
                <x-form-select name="difficulty" label="Difficulty">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </x-form-select>

                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
                    Active
                </label>

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Back</a>
                    <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">Update Course</button>
                </div>
            </form>
        </div>
    </div>
@endsection

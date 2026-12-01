@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    @include('partials.errors')

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $course->name) }}"><br><br>

        <label>Description</label>
        <textarea name="description">{{ old('description', $course->description) }}</textarea><br><br>

        <label>Duration</label>
        <input type="number" name="duration" min="1"
               value="{{ old('duration', $course->duration) }}"><br><br>

        <label>Fee</label>
        <input type="number" step="0.01" name="fee" min="0"
               value="{{ old('fee', $course->fee) }}"><br><br>

        <label>Difficulty</label>
        <select name="difficulty">
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select><br><br>

        <input type="hidden" name="is_active" value="0">
        <label>
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
            Active
        </label><br><br>

        <button type="submit">Update Course</button>
    </form>

    <br>
    <a href="{{ route('courses.index') }}">Back to Courses</a>
@endsection

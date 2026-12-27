@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Edit Student</h1>

        @include('partials.errors')

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <form action="{{ route('students.update', $student) }}" method="POST" class="flex flex-col gap-5">
                @csrf
                @method('PUT')
                <x-form-input name="name" label="Name" :value="old('name', $student->name)" />
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <x-form-input name="email" label="Email" type="email" :value="old('email', $student->email)" />
                    <x-form-input name="phone" label="Phone" :value="old('phone', $student->phone)" />
                </div>
                <x-form-textarea name="address" label="Address" :value="old('address', $student->address)" />
                <x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="old('date_of_birth', $student->date_of_birth?->format('Y-m-d'))" />

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                    <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 px-4 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Back</a>
                    <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">Update Student</button>
                </div>
            </form>
        </div>
    </div>
@endsection

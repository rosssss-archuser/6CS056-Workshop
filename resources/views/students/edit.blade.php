@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-semibold mb-6">Edit Student</h2>

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $student->name) }}" class="w-full border border-slate-300 rounded-md px-3 py-2" required>
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" class="w-full border border-slate-300 rounded-md px-3 py-2" required>
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium mb-1">Phone</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $student->phone) }}" class="w-full border border-slate-300 rounded-md px-3 py-2" required>
                @error('phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="block text-sm font-medium mb-1">Address</label>
                <textarea id="address" name="address" rows="3" class="w-full border border-slate-300 rounded-md px-3 py-2" required>{{ old('address', $student->address) }}</textarea>
                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="date_of_birth" class="block text-sm font-medium mb-1">Date of Birth</label>
                <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $student->date_of_birth) }}" class="w-full border border-slate-300 rounded-md px-3 py-2" required>
                @error('date_of_birth')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-md hover:bg-amber-700">Update Student</button>
                <a href="{{ route('students.index') }}" class="bg-slate-300 text-slate-800 px-4 py-2 rounded-md hover:bg-slate-400">Back</a>
            </div>
        </form>
    </div>
@endsection

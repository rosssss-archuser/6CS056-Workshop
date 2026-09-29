@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold">Student Details</h2>
            <a href="{{ route('students.index') }}" class="bg-slate-300 text-slate-800 px-4 py-2 rounded-md hover:bg-slate-400">Back</a>
        </div>

        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-slate-500">Name</dt>
                <dd class="mt-1 text-lg">{{ $student->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Email</dt>
                <dd class="mt-1 text-lg">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Phone</dt>
                <dd class="mt-1 text-lg">{{ $student->phone }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Date of Birth</dt>
                <dd class="mt-1 text-lg">{{ \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Address</dt>
                <dd class="mt-1 text-lg">{{ $student->address }}</dd>
            </div>
        </dl>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1 class="mb-4 text-2xl font-semibold text-gray-900">Student Details</h1>
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="text-base font-medium text-gray-900">{{ $student->id }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="text-base font-medium text-gray-900">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-base font-medium text-gray-900">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="text-base font-medium text-gray-900">{{ $student->phone }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="text-base font-medium text-gray-900">{{ $student->address }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Age</p>
                <p class="text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>
        </div>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Students
            </a>
        </div>
    </div>
@endsection

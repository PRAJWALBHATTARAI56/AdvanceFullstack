@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1 class="mb-4 text-2xl font-semibold text-gray-900">Edit Course</h1>
    <form action="{{ route('courses.update', $course) }}" method="POST" class="w-full max-w-xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        @csrf
        @method('PUT')
        @include('course._form')
        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Update Course
            </button>
            <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
        </div>
    </form>
@endsection

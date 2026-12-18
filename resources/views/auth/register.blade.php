@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-4 text-2xl font-semibold text-gray-900">Create an account</h1>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <x-form-input label="Name" name="name" />
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Password" name="password" type="password" />
            <x-form-input label="Confirm Password" name="password_confirmation" type="password" />
            <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Register
            </button>
            <a href="{{ route('login') }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:text-blue-800">
                I already have an account
            </a>
        </form>
    </div>
@endsection

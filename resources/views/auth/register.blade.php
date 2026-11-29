@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Create an account</h1>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <x-form-input label="Name" name="name" />
        <x-form-input label="Email" name="email" type="email" />
        <x-form-input label="Password" name="password" type="password" />
        <x-form-input label="Confirm Password" name="password_confirmation" type="password" />
        <button type="submit" class="btn">Register</button>
        <a href="{{ route('login') }}">I already have an account</a>
    </form>
@endsection

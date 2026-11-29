@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <x-form-input label="Email" name="email" type="email" />
        <x-form-input label="Password" name="password" type="password" />
        <button type="submit" class="btn">Log in</button>
        <a href="{{ route('register') }}">Create an account</a>
    </form>
@endsection

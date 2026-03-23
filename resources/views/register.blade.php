@extends('layouts.app')

@section('title', 'Register | Auth App')

@section('content')
    <main class="page">
        <section class="card">
            <h1 class="title">Register</h1>

            @if($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <p class="field-error">{{ $message }}</p>
                @enderror

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror

                <label for="password_confirmation">Confirm Password:</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>

                <div class="actions">
                    <button type="submit" class="btn btn-register">Register</button>
                </div>
            </form>

            <p class="small">Already have an account? <a href="{{ route('login') }}">Login</a></p>
        </section>
    </main>
@endsection

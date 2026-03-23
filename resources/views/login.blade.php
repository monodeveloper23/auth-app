@extends('layouts.app')

@section('title', 'Login | Auth App')

@section('content')
    <main class="page">
        <section class="card">
            <h1 class="title">Login</h1>

            @if($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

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

                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>

                <div class="actions">
                    <button type="submit" class="btn btn-login">Login</button>
                </div>
            </form>

            <p class="small">No account? <a href="{{ route('register') }}">Register</a></p>
        </section>
    </main>
@endsection

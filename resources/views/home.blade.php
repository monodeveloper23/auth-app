@extends('layouts.app')

@section('title', 'Home | Auth App')

@section('content')
    <main class="page">
        <section class="card">
            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @auth
                <h1 class="title">Hey!!, {{ auth()->user()->name }}!</h1>
                <p class="subtitle">You are logged in to the Auth App. This page now shows queues, collections, cache, HTTP, and Eloquent in action.</p>
                <div class="details">
                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    <p><strong>Member since:</strong> {{ auth()->user()->created_at->format('M j, Y') }}</p>
                </div>

                <section class="dashboard-grid">
                    <article class="info-card">
                        <h2>Cached user count</h2>
                        <p class="stat">{{ $userCount }}</p>
                        <p class="info-text">This number comes from Eloquent and is saved in cache for 5 minutes.</p>
                    </article>

                    <article class="info-card">
                        <h2>Newest users</h2>
                        <ul class="info-list">
                            @forelse($newestUsers as $user)
                                <li>{{ $user['name'] }} <span>{{ $user['joined_ago'] }}</span></li>
                            @empty
                                <li>No users yet.</li>
                            @endforelse
                        </ul>
                    </article>

                    <article class="info-card">
                        <h2>Email domains</h2>
                        <ul class="tag-list">
                            @forelse($emailDomains as $domain)
                                <li>{{ $domain }}</li>
                            @empty
                                <li>No domains yet.</li>
                            @endforelse
                        </ul>
                        <p class="info-text">These were shaped with a collection after loading the users.</p>
                    </article>
                </section>

                <div class="actions">
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-login">Logout</button>
                    </form>
                </div>
            @else
                <h1 class="title">Hey!!</h1>
                <p class="subtitle">If yu're new here click on <b style="color: #28a745;">Register</b>.</p>
                <div class="actions">
                    <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-register">Register</a>
                </div>
                <p class="small">Already have an account? Use <b style="color: #007bff;">Login</b>.</p>
            @endauth

            <section class="feed-card">
                <h2>Learning feed from a public API</h2>
                <p class="feed-text">These posts are loaded with Laravel's HTTP client and cached for 10 minutes.</p>

                <div class="feed-list">
                    @forelse($learningFeed as $post)
                        <article class="feed-item">
                            <h3>{{ $post['title'] }}</h3>
                            <p>{{ $post['body'] }}</p>
                        </article>
                    @empty
                        <article class="feed-item">
                            <h3>Feed not available right now</h3>
                            <p>The app handled the API problem and kept the page working.</p>
                        </article>
                    @endforelse
                </div>
            </section>
        </section>
    </main>
@endsection

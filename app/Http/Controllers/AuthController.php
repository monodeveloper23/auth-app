<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeMessage;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

// handles login register and logout.
class AuthController extends Controller
{
    // shows login page.
    public function showLoginForm()
    {
        return view('login');
    }

    // checks login form and tries login.
    public function login(LoginRequest $request)
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', 'Welcome back, '.Auth::user()->name.'!');
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Email and password do not match our records.']);
    }

    // shows register page.
    public function showRegisterForm()
    {
        return view('register');
    }

    // creates user and starts welcome job.
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'password' => $request->validated('password'),
        ]);

        Auth::login($user);

        // clear old dashboard cache so new user shows fast.
        Cache::forget('dashboard.user_count');
        Cache::forget('dashboard.newest_users.v2');

        // this job runs in queue worker.
        SendWelcomeMessage::dispatch($user);

        return redirect()->route('home')->with('success', 'Account created successfully. You are now logged in.');
    }

    // logs out user and clears session.
    public function logout(\Illuminate\Http\Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

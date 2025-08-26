<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showSignUp()
    {
        return view('auth.sign_up');
    }

    public function showSignIn()
    {
        return view('auth.sign_in');
    }

    public function signUpPost(Request $request)
    {
        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create the user
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('sign_in')->with('success', 'Sign up successful. Please sign in.');
    }

    public function signInPost(Request $request)
    {
        // Validate the request data
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Attempt to log the user in
        if (auth()->attempt($credentials)) {
            // Redirect to intended page or home
            return redirect()->intended('/')->with('success', 'Sign in successful.');
        }

        // If authentication fails, redirect back with an error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showHome()
    {
        $user = auth()->user();
        $tasks = $user->tasks()->orderBy('created_at','asc')->get();
        return view('pages.home', compact('user', 'tasks'));
    }

    public function logOut()
    {
        auth()->logout();
        return redirect()->route('sign_in')->with('success', 'You have been logged out successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function redirectTo()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role_id === 1) {
                return redirect()->route('dashboard')->with('info', "Welcome back, {$user->name}");
            } else {
                return redirect()->route('queue-counter')->with('info', "Welcome, {$user->name}. Enjoy your duty!");
            }
        }

        if (Session::has('token_session')) {
            $frontMessage = "Welcome back, please wait until your turn";
        } else {
            $frontMessage = 'Welcome to Frontdesk, anything we can help?';
        }

        return redirect()->route('form')->with('info', $frontMessage);
    }

    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $remember_me = $request->remember_me ?? false;
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        if (Auth::attempt($credentials, $remember_me)) {
            $user = Auth::user();
            $user->is_login = true;
            $user->last_login = Carbon::now();
            $user->save();

            $request->session()->regenerate();

            $redirectUrl = route('counter');
            if ($user->role_id === 1) {
                $redirectUrl = route('dashboard');
                $message = "Welcome back, {$user->name}";
            } else {
                $message = "Welcome, {$user->name}. Enjoy your duty!";
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect_url' => $redirectUrl
                ]);
            }

            return redirect()->to($redirectUrl)->with('info', $message);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials do not match our records.',
            ], 422);
        }

        return redirect()->back()->with('error', 'These credentials do not match our records');
    }

    public function logout()
    {
        $user = Auth::user();
        $user->is_login = false;
        $user->save();

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')->with('info', "See you, {$user->name}. Thanks for your effort!");
    }
}

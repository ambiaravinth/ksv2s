<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('home', ['auth' => 'login'])
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credentials = $validator->safe()->only(['email', 'password']) + ['is_active' => true];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return redirect()
                ->route('home', ['auth' => 'login'])
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('status', 'You are signed in.');
    }

    public function register(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('home', ['auth' => 'register'])
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $data = $validator->validated();

        $user = User::create([
            'name' => explode('@', $data['email'], 2)[0],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_NORMAL,
        ]);
        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('home', ['auth' => 'login'])
            ->with('status', 'A verification email has been sent. Please check your inbox.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home', ['auth' => 'login'])
            ->with('status', 'You are signed out.');
    }
}

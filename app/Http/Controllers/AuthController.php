<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function login()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function register(Request $request)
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
        ]);
        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('home', ['auth' => 'login'])
            ->with('status', 'A verification email has been sent. Please check your inbox.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logout()
    {
        //
    }
}

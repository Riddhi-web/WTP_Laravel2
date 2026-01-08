<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Show register page
    public function show()
    {
        return view('register');
    }

    // Handle register form submit
    public function store(Request $request)
    {

        $request->validate([
            'fullname' => 'required|string|min:3',
            'email'    => 'required|email|unique:users,email',
            'mobile'   => 'required|digits:10',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'fullname' => $request->fullname,
            'email'    => $request->email,
            'mobile'   => $request->mobile,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')
       ->with('success', 'Registration Successful. please login')
       ->with('email', $request->email);

    }
}

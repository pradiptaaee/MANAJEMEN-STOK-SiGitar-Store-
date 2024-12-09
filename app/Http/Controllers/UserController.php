<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
    public function loginAction(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        if (Auth::attempt(['username'=>$request->username, 'password' => $request->password])){
            $request->session()->regenerate();
            return redirect()->route('home');
            // return 'Login Berhasil';
        }
        return back()->withErrors([
            'username' => 'Salah kombinasi username dan password',
        ]);
    }
    public function login()
    {
        $title = 'Login';
        return view('user.login', compact('title'));
    }

    public function index()
    {
        $title = 'Data User';
        $users = User::all();
        return view('user.index', compact('title', 'users'));
    }
}

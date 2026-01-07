<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login()
    {
        $title = 'Login';
        return view('auth.login', compact('title'));
    }

    public function loginAction(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $remember = $request->has('remember');

        // Tambahkan variabel $remember sebagai argumen kedua di Auth::attempt
        if (Auth::attempt(['username' => $request->username, 'password' => $request->password], $remember)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'username' => 'Salah kombinasi username dan password',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('iuser.login');
    }

    public function password()
    {
        $title = 'Password';
        return view('auth.password', compact('title'));
    }

    public function passwordAction(Request $request)
    {
        $request->validate([
            'pass1' => 'required',
            'pass2' => 'required',
            'pass3' => 'required',
        ]);

        if (!Hash::check($request->pass1, Auth::user()->password)) {
            return back()->withErrors(['pass1' => 'Password lama salah']);
        }

        if ($request->pass2 != $request->pass3) {
            return back()->withErrors(['pass2' => 'Password baru dan konfirmasi harus sama']);
        }

        User::where('id_user', Auth::id())->update([
            'password' => Hash::make($request->pass2)
        ]);

        return redirect()->route('auth.password')->with(['success' => 'password berhasil diubah']);
    }
}
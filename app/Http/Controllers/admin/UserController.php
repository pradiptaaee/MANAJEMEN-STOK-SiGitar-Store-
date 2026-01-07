<?php

namespace App\Http\Controllers\admin; // Tambahkan \Admin

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data User';
        $q = $request->query('q');

        $users = User::where('nama_user', 'like', '%' . $q . '%')
            ->paginate(7)
            ->withQueryString();

        return view('admin.user.index', compact('title', 'q', 'users'));
    }

    public function create()
    {
        $title = 'Tambah User';
        $levels = ['admin', 'user'];
        return view('admin.user.create', compact('title', 'levels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required',
            'username' => 'required|unique:users,username', // Menggunakan validasi Laravel lebih bersih
            'password' => 'required',
            'telpon' => 'required',
            'email' => 'required|email',
            'level' => 'required',
        ]);

        $user = new User($request->all());
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('admin.user.index')->with(['success' => 'data user berhasil ditambah']);
    }

    public function edit(User $user)
    {
        $title = 'edit user';
        $levels = ['admin', 'user'];
        return view('admin.user.edit', compact('title', 'user', 'levels'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama_user' => 'required',
            'username' => 'required',
            'telpon' => 'required',
            'level' => 'required',
            'email' => 'required|email',
        ]);

        // Cek jika username sudah dipakai user lain
        if (User::where('username', $request->username)->where('id_user', '<>', $user->id_user)->first()) {
            return back()->withErrors(['username' => 'username sudah terdaftar!']);
        }

        $user->nama_user = $request->nama_user;
        $user->username = $request->username;
        $user->telpon = $request->telpon;
        $user->email = $request->email;
        $user->level = $request->level;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.user.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'Data berhasil dihapus!');
    }
}
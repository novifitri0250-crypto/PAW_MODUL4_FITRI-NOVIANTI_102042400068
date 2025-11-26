<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // tampilkan daftar semua pengguna dari tabel users
    public function index() {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // tampilkan form untuk menambah pengguna baru
    public function create() {
        return view('users.create');
    }

    // tampilkan detail pengguna (redirect ke edit jika tidak ada view show)
    public function show($id) {
        return redirect()->route('users.edit', $id);
    }

    // simpan pengguna baru ke dalam tabel users
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable',
        ]);

        User::create($request->only(['name','email','phone']));
        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    // tampilkan form untuk mengedit pengguna yang sudah ada
    public function edit($id) {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // simpan perubahan pengguna ke dalam tabel users
    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'phone' => 'nullable',
        ]);

        $user->update($request->only(['name','email','phone']));
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    // hapus pengguna dari tabel users
    public function destroy($id) {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}

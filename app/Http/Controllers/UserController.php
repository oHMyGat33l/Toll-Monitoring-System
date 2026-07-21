<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\PasswordReset;
use App\Helpers\ActivityLogger;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->get();

        $resetRequests = PasswordReset::with('user')
            ->pending()
            ->latest()
            ->get();

        return view('users.index', compact(
            'users',
            'resetRequests'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'username' => 'required|max:50|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required|in:manager,supervisor',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // REVISI: Format (Kategori, Deskripsi)
        ActivityLogger::log('Menambahkan user baru : ' . $user->nama);
    
        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|max:100',
            'username' => 'required|max:50|unique:users,username,' . $user->id,
            'role' => 'required|in:manager,supervisor',
        ]);

        $data = ['nama' => $request->nama, 'username' => $request->username, 'role' => $request->role];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // REVISI: Format (Kategori, Deskripsi)
        ActivityLogger::log('Mengubah data user : ' . $user->nama);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $user->id) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $namaUser = $user->nama;
        $user->delete();

        // REVISI: Format (Kategori, Deskripsi)
        ActivityLogger::log('Menghapus user : ' . $namaUser);

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
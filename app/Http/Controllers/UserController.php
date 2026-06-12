<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::when($search, function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhere('username', 'like', "%$search%");
        })->latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => ['nullable', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email'    => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'status'   => 'required|in:active,pending,inactive',
            'password' => 'nullable|min:6',
        ]);

        $user->name     = $request->name;
        $user->username = $request->username;
        $user->email    = $request->email;
        $user->status   = $request->status;
        $isAdmin        = $request->has('is_admin');
        $user->is_admin = $isAdmin;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // --- LOGIKA HAK AKSES BARU ---
        if ($isAdmin) {
            // Jika dia Admin, otomatis berikan "Kunci Master" (Atau bisa dikosongkan jika sistem gate-mu mendeteksi is_admin)
            $user->permissions = ['registration' => 'full', 'permit' => 'full', 'claim' => 'full', 'rates' => 'full'];
        } else {
            // Jika user biasa, simpan sesuai centangan
            $user->permissions = $request->has('permissions') ? $request->permissions : [];
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Data User berhasil diperbarui!');
    }

    // HAPUS USER
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Mencegah bunuh diri (Admin hapus akun sendiri saat login)
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    // --- TAMBAHAN BARU: FORM TAMBAH USER ---
    public function create()
    {
        return view('users.create');
    }

    // --- TAMBAHAN BARU: PROSES SIMPAN USER BARU ---
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'status'   => 'required|in:active,pending,inactive',
        ]);

        $user = new User();
        $user->name     = $request->name;
        $user->username = $request->username;
        $user->email    = $request->email;
        $user->status   = $request->status;
        $user->password = Hash::make($request->password);

        $isAdmin        = $request->has('is_admin');
        $user->is_admin = $isAdmin;

        // --- LOGIKA HAK AKSES BARU ---
        if ($isAdmin) {
            $user->permissions = ['registration' => 'full', 'permit' => 'full', 'claim' => 'full', 'rates' => 'full'];
        } else {
            $user->permissions = $request->has('permissions') ? $request->permissions : [];
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User baru berhasil ditambahkan!');
    }
}

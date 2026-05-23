<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403);
        }

        $users = User::with(['company', 'department'])->latest()->get();
        $companies = Company::all();
        $departments = Department::all();

        return view('users.index', compact('users', 'companies', 'departments'));
    }

    // Tambah User Baru oleh Admin
        // Tambah User Baru oleh Admin
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'Admin') {
            abort(403);
        }

        // Optimasi validasi agar lebih toleran dan memberikan pesan yang jelas
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6', // Diturunkan ke minimal 6 karakter agar lebih mudah uji coba
            'role' => 'required|in:Requestor,Approver,Finance,Admin',
            'company_id' => 'required|exists:companies,id',
            'department_id' => 'required|exists:departments,id',
        ]);

        \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => $validated['role'],
            'company_id' => $validated['company_id'],
            'department_id' => $validated['department_id'],
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'User baru berhasil didaftarkan ke sistem.');
    }


    // Edit & Update Data User
    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'Admin') abort(403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:Requestor,Approver,Finance,Admin',
            'company_id' => 'required|exists:companies,id',
            'department_id' => 'required|exists:departments,id',
            'password' => 'nullable|string|min:8'
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'company_id' => $validated['company_id'],
            'department_id' => $validated['department_id'],
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->back()->with('success', "Data user {$user->name} berhasil diperbarui.");
    }

    // Mengubah Status Aktif / Tidak Aktif (Pengganti Hapus)
    public function toggleStatus(User $user)
    {
        if (auth()->user()->role !== 'Admin') abort(403);

        // Cegah admin menonaktifkan akunnya sendiri
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusText = $user->is_active ? 'Diaktifkan' : 'Dinonaktifkan';

        return redirect()->back()->with('success', "Status user {$user->name} berhasil menjadi {$statusText}.");
    }
}

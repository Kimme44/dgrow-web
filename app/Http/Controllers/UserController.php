<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        return view('users.index', [
            'users' => User::orderBy('role', 'asc')->orderBy('name', 'asc')->get(),
            'divisions' => [
                'Core Team (CEO/COO/CAO/CFO)',
                'Event Department',
                'Facilities Department',
                'Communication Department',
                'Social Media Specialist',
                'Creative & Documentation Department',
            ],
        ]);
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')],
            'division' => ['nullable', 'string', 'max:100'],
            'role' => ['required', Rule::in(['admin', 'member'])],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'division' => $validated['division'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Akun pengurus baru berhasil dibuat.');
    }

    public function resetPassword(Request $request, User $user)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:6'],
        ]);

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Password untuk ' . $user->name . ' berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $user->delete();

        return back()->with('success', 'Akun pengurus berhasil dihapus.');
    }
}
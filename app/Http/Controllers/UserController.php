<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public const DIVISIONS = [
        'CEO',
        'COO',
        'CAO',
        'CFO',
        'Event Department',
        'Facilities Department',
        'Communication Department',
        'Social Media Specialist',
        'Creative & Documentation Department',
    ];

    public function index()
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        return view('users.index', [
            'users' => User::orderByRaw("FIELD(role, 'admin', 'member')")->latest()->get(),
            'divisions' => self::DIVISIONS,
        ]);
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'division' => 'required|string|max:100',
            'role' => 'required|in:admin,member',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'division' => $validated['division'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Akun pengurus berhasil dibuat.');
    }

    public function destroy(User $user)
    {
        abort_if(auth()->user()->role !== 'admin', 403);
        abort_if(auth()->id() === $user->id, 403, 'Tidak dapat menghapus akun sendiri.');

        $user->delete();
        return back()->with('success', 'Akun pengurus berhasil dihapus.');
    }
}
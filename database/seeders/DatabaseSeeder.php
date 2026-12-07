<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $coreTeam = [
            ['name' => 'Fadil Arsandi', 'email' => 'fadil@dgrow.id', 'role' => 'admin', 'division' => 'CEO'],
            ['name' => 'Fatdya Desmara', 'email' => 'fatdya@dgrow.id', 'role' => 'admin', 'division' => 'COO'],
            ['name' => 'Alfa Henokh', 'email' => 'alfa@dgrow.id', 'role' => 'admin', 'division' => 'CAO'],
            ['name' => 'Nabila Putri', 'email' => 'nabila@dgrow.id', 'role' => 'admin', 'division' => 'CFO'],
        ];

        foreach ($coreTeam as $member) {
            User::create([
                'name' => $member['name'],
                'email' => $member['email'],
                'password' => Hash::make('dgrow2026'),
                'role' => $member['role'],
                'division' => $member['division'],
            ]);
        }
    }
}
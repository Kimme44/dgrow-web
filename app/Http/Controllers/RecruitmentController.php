<?php

namespace App\Http\Controllers;

use App\Models\Recruitment;
use Illuminate\Http\Request;

class RecruitmentController extends Controller
{
    public function edit()
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        return view('recruitment.edit', [
            'recruitment' => Recruitment::first(),
            'availableDivisions' => Recruitment::DIVISIONS,
        ]);
    }

    public function update(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'batch_title' => 'required|string|max:150',
            'description' => 'required|string|max:600',
            'divisions' => 'nullable|array',
            'divisions.*' => 'string|max:100',
            'requirements' => 'nullable|string|max:1000',
            'deadline' => 'nullable|date',
            'gform_url' => 'required|url|max:255',
        ]);

        Recruitment::updateOrCreate(
            ['id' => 1],
            [
                'batch_title' => $validated['batch_title'],
                'description' => $validated['description'],
                'divisions' => $validated['divisions'] ?? [],
                'requirements' => $validated['requirements'],
                'deadline' => $validated['deadline'],
                'gform_url' => $validated['gform_url'],
                'is_open' => $request->boolean('is_open'),
            ]
        );

        return back()->with('success', 'Pengaturan Open Recruitment berhasil disimpan.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'content' => 'required|string|max:255',
            'link_url' => 'nullable|url|max:255',
        ]);

        Announcement::create([
            'content' => $validated['content'],
            'link_url' => $validated['link_url'],
            'is_active' => true,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Berita berjalan berhasil ditambahkan.');
    }

    public function toggle(Announcement $announcement)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $announcement->update([
            'is_active' => ! $announcement->is_active,
        ]);

        return back()->with('success', 'Status berita berjalan diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $announcement->delete();

        return back()->with('success', 'Berita berjalan berhasil dihapus.');
    }
}
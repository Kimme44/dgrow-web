<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        return view('activities.index', [
            'activities' => Activity::orderBy('event_date', 'desc')->latest()->get(),
            'announcements' => \App\Models\Announcement::latest()->get(),
            'categories' => Activity::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'location' => 'nullable|string|max:150',
            'event_date' => 'required|date',
            'description' => 'required|string|max:400',
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $file = $request->file('photo');
        $filename = time() . '_' . Str::slug($validated['title']) . '.' . $file->getClientOriginalExtension();

        $supabaseUrl = rtrim((string) env('SUPABASE_URL'), '/');
        $supabaseKey = (string) env('SUPABASE_SERVICE_KEY');

        if ($supabaseUrl && $supabaseKey) {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $supabaseKey,
                'apikey' => $supabaseKey,
            ])->withBody(
                file_get_contents($file->getRealPath()),
                $file->getMimeType()
            )->post("{$supabaseUrl}/storage/v1/object/activities/{$filename}");

            if ($response->failed()) {
                return back()->withErrors(['photo' => 'Gagal mengunggah foto ke Supabase Storage.']);
            }

            $photoPath = "{$supabaseUrl}/storage/v1/object/public/activities/{$filename}";
        } else {
            $file->move(public_path('uploads/activities'), $filename);
            $photoPath = 'uploads/activities/' . $filename;
        }

        Activity::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'location' => $validated['location'],
            'event_date' => $validated['event_date'],
            'description' => $validated['description'],
            'photo' => $photoPath,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Dokumentasi kegiatan berhasil ditambahkan.');
    }

    public function destroy(Activity $activity)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $supabaseUrl = rtrim((string) env('SUPABASE_URL'), '/');
        $supabaseKey = (string) env('SUPABASE_SERVICE_KEY');

        if (str_starts_with($activity->photo, 'http') && $supabaseUrl && $supabaseKey) {
            $filename = basename(parse_url($activity->photo, PHP_URL_PATH));
            Http::withHeaders([
                'Authorization' => 'Bearer ' . $supabaseKey,
                'apikey' => $supabaseKey,
            ])->delete("{$supabaseUrl}/storage/v1/object/activities/{$filename}");
        } else {
            $fullPath = public_path($activity->photo);
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }
        }

        $activity->delete();

        return back()->with('success', 'Dokumentasi kegiatan berhasil dihapus.');
    }
}
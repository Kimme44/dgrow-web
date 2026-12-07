<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with('uploader')->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($request->search) . '%']);
        }

        return view('dashboard', [
            'documents' => $query->get(),
            'categories' => Document::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'type' => 'required|in:folder,file',
            'drive_url' => 'required|url',
            'description' => 'nullable|string|max:500',
            'access_note' => 'nullable|string|max:100',
        ]);

        $validated['user_id'] = auth()->id();
        Document::create($validated);

        return back()->with('success', 'Tautan dokumen berhasil ditambahkan.');
    }

    public function update(Request $request, Document $document)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'type' => 'required|in:folder,file',
            'drive_url' => 'required|url',
            'description' => 'nullable|string|max:500',
            'access_note' => 'nullable|string|max:100',
        ]);

        $document->update($validated);

        return back()->with('success', 'Tautan dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $document->delete();
        return back()->with('success', 'Tautan dokumen berhasil dihapus.');
    }
}
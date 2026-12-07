<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-[#082454] leading-tight">
                    Portal Dokumen Internal DGROW
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pusat tautan folder & dokumen operasional program DGROW Community
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if(auth()->user()->division)
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold">
                        {{ auth()->user()->division }}
                    </span>
                @endif
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ auth()->user()->role === 'admin' ? 'bg-[#082454] text-white' : 'bg-blue-50 text-[#082454]' }}">
                    {{ auth()->user()->role === 'admin' ? 'Admin / Core Team' : 'Member / Pengurus' }}
                </span>
            </div>
        </div>
    </x-slot>

    <div x-data="{
            isEditOpen: false,
            editDoc: { id: '', title: '', category: '', type: 'folder', drive_url: '', access_note: '', description: '' }
         }"
         class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validasi Error --}}
            @if($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Tambah Link Google Drive (Khusus Admin) --}}
            @if(auth()->user()->role === 'admin')
                <div x-data="{ open: false }" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 flex items-center justify-between bg-slate-50/70 border-b border-slate-100">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm">Kelola Tautan Google Drive</h3>
                            <p class="text-xs text-slate-500">Tambahkan link folder program atau dokumen penting DGROW.</p>
                        </div>
                        <button type="button" @click="open = !open"
                                class="px-4 py-2 rounded-lg bg-[#082454] text-white text-xs font-semibold hover:bg-[#0d357a] transition">
                            <span x-show="!open">+ Tambah Tautan</span>
                            <span x-show="open" style="display: none;">Tutup Form</span>
                        </button>
                    </div>

                    <form x-show="open" style="display: none;" action="{{ route('documents.store') }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Dokumen / Folder *</label>
                                <input type="text" name="title" value="{{ old('title') }}" required
                                       placeholder="Contoh: Bank Materi Workshop SMA/SMK"
                                       class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Program / Divisi *</label>
                                <select name="category" required
                                        class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Tautan *</label>
                                <select name="type" required
                                        class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                                    <option value="folder" @selected(old('type') === 'folder')>Folder Google Drive</option>
                                    <option value="file" @selected(old('type') === 'file')>File Tunggal (PDF / Docs / Sheet)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">URL Google Drive *</label>
                                <input type="url" name="drive_url" value="{{ old('drive_url') }}" required
                                       placeholder="https://drive.google.com/drive/folders/..."
                                       class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Akses</label>
                                <input type="text" name="access_note" value="{{ old('access_note', 'Semua Pengurus') }}"
                                       placeholder="Contoh: Restricted Core Team"
                                       class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat (Opsional)</label>
                            <textarea name="description" rows="2"
                                      placeholder="Jelaskan isi folder atau kegunaan dokumen ini..."
                                      class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">{{ old('description') }}</textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a] transition">
                                Simpan Tautan
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Filter & Pencarian --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <form action="{{ route('dashboard') }}" method="GET" class="grid sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-5">
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari judul dokumen atau folder..."
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                    </div>
                    <div class="sm:col-span-5">
                        <select name="category"
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                            <option value="">Semua Kategori Program & Divisi</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex gap-2">
                        <button type="submit"
                                class="w-full px-4 py-2 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a] transition">
                            Filter
                        </button>
                        @if(request()->filled('search') || request()->filled('category'))
                            <a href="{{ route('dashboard') }}"
                               class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-medium hover:bg-slate-50 flex items-center justify-center">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Daftar Kartu Dokumen --}}
            @if($documents->isEmpty())
                <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center">
                    <p class="text-slate-600 font-medium">Belum ada tautan dokumen yang ditemukan.</p>
                    <p class="text-xs text-slate-400 mt-1">
                        {{ auth()->user()->role === 'admin' ? 'Klik tombol "+ Tambah Tautan" di atas untuk menambahkan link Google Drive pertama.' : 'Silakan hubungi Core Team jika membutuhkan akses folder tertentu.' }}
                    </p>
                </div>
            @else
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($documents as $doc)
                        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between hover:border-[#082454]/40 transition">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $doc->type === 'folder' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-[#082454] border border-blue-200' }}">
                                        {{ $doc->type === 'folder' ? 'Folder Drive' : 'File Dokumen' }}
                                    </span>
                                    <span class="text-[11px] font-medium text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-full">
                                        {{ $doc->access_note }}
                                    </span>
                                </div>

                                <span class="text-xs font-semibold text-[#082454]">{{ $doc->category }}</span>
                                <h4 class="font-bold text-slate-900 text-base mt-1 leading-snug">
                                    {{ $doc->title }}
                                </h4>

                                @if($doc->description)
                                    <p class="text-sm text-slate-600 mt-2 line-clamp-3">
                                        {{ $doc->description }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-400">
                                    Oleh {{ $doc->uploader->name ?? 'Admin' }}
                                </span>

                                <div class="flex items-center gap-1.5">
                                    @if(auth()->user()->role === 'admin')
                                        <button type="button"
                                                @click="
                                                    editDoc = {{ Js::from([
                                                        'id' => $doc->id,
                                                        'title' => $doc->title,
                                                        'category' => $doc->category,
                                                        'type' => $doc->type ?? 'folder',
                                                        'drive_url' => $doc->drive_url,
                                                        'access_note' => $doc->access_note ?? 'Semua Pengurus',
                                                        'description' => $doc->description ?? '',
                                                    ]) }};
                                                    isEditOpen = true;
                                                "
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-[#082454] hover:bg-blue-50 transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('documents.destroy', $doc) }}" method="POST"
                                              onsubmit="return confirm('Hapus tautan dokumen ini dari portal?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ $doc->drive_url }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg bg-[#082454] text-white text-xs font-semibold hover:bg-[#0d357a] transition">
                                        Buka Drive ↗
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Modal Edit Tautan Google Drive --}}
            @if(auth()->user()->role === 'admin')
                <div x-show="isEditOpen" style="display: none;"
                     class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 px-4">
                    <div @click.away="isEditOpen = false" class="bg-white w-full max-w-lg rounded-2xl border border-slate-200 p-6 shadow-xl">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="font-bold text-lg text-[#082454]">Edit Tautan Google Drive</h3>
                            <button type="button" @click="isEditOpen = false" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                        </div>

                        <form x-bind:action="'/documents/' + editDoc.id" method="POST" class="mt-4 space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Dokumen / Folder *</label>
                                <input type="text" name="title" x-model="editDoc.title" required
                                       class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Program / Divisi *</label>
                                    <select name="category" x-model="editDoc.category" required
                                            class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                                        @foreach($categories as $category)
                                            <option value="{{ $category }}">{{ $category }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Tautan *</label>
                                    <select name="type" x-model="editDoc.type" required
                                            class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                                        <option value="folder">Folder Google Drive</option>
                                        <option value="file">File Tunggal (PDF / Docs / Sheet)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-3 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">URL Google Drive *</label>
                                    <input type="url" name="drive_url" x-model="editDoc.drive_url" required
                                           class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Akses</label>
                                    <input type="text" name="access_note" x-model="editDoc.access_note"
                                           class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat (Opsional)</label>
                                <textarea name="description" rows="2" x-model="editDoc.description"
                                          class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]"></textarea>
                            </div>

                            <div class="pt-2 flex justify-end gap-3">
                                <button type="button" @click="isEditOpen = false"
                                        class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="px-5 py-2 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a]">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
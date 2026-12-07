<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-xl text-[#082454] leading-tight">
                Dokumentasi Kegiatan DGROW
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Unggah foto dan ringkasan kegiatan yang sudah terlaksana untuk ditampilkan di halaman profil publik
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Kelola Berita Berjalan (Running Text Atas) --}}
            <div x-data="{ openTicker: false }" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 flex items-center justify-between bg-slate-50/70 border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Berita Berjalan (Top Running Text)</h3>
                        <p class="text-xs text-slate-500">Teks pengumuman yang berjalan di bagian paling atas halaman depan.</p>
                    </div>
                    <button type="button" @click="openTicker = !openTicker"
                            class="px-4 py-2 rounded-lg bg-[#082454] text-white text-xs font-semibold hover:bg-[#0d357a] transition">
                        <span x-show="!openTicker">Kelola Running Text ({{ $announcements->count() }})</span>
                        <span x-show="openTicker" style="display: none;">Tutup</span>
                    </button>
                </div>

                <div x-show="openTicker" style="display: none;" class="p-6 space-y-5">
                    <form action="{{ route('announcements.store') }}" method="POST" class="grid md:grid-cols-12 gap-3 items-end">
                        @csrf
                        <div class="md:col-span-6">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Teks Berita / Pengumuman *</label>
                            <input type="text" name="content" required maxlength="255"
                                   placeholder="Contoh: DGROW membuka kolaborasi Workshop Sekolah SMA/SMK untuk semester ini!"
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Link Tujuan (Opsional)</label>
                            <input type="url" name="link_url"
                                   placeholder="https://instagram.com/dgrow.in"
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                        </div>
                        <div class="md:col-span-2">
                            <button type="submit"
                                    class="w-full px-4 py-2.5 rounded-lg bg-[#082454] text-white text-xs font-semibold hover:bg-[#0d357a] transition">
                                + Tambah
                            </button>
                        </div>
                    </form>

                    @if($announcements->isNotEmpty())
                        <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl">
                            @foreach($announcements as $item)
                                <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-sm">
                                    <div class="flex items-center gap-2.5">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        <span class="text-slate-800">{{ $item->content }}</span>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <form action="{{ route('announcements.toggle', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-xs font-semibold text-[#082454] hover:underline">
                                                {{ $item->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('announcements.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus berita berjalan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Form Upload Kegiatan --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Tambah Dokumentasi Kegiatan Baru</h3>

                <form action="{{ route('activities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kegiatan / Acara *</label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   placeholder="Contoh: Workshop Public Speaking & Personal Branding"
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Program *</label>
                            <select name="category" required
                                    class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pelaksanaan *</label>
                            <input type="date" name="event_date" value="{{ old('event_date') }}" required
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi / Sekolah / Mitra (Opsional)</label>
                            <input type="text" name="location" value="{{ old('location') }}"
                                   placeholder="Contoh: SMK Negeri 1 Bekasi / Forum Remaja"
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Dokumentasi (JPG/PNG/WEBP, Maks 3MB) *</label>
                            <input type="file" name="photo" accept="image/*" required
                                   class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-[#082454] hover:file:bg-blue-100">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Singkat Kegiatan *</label>
                        <textarea name="description" rows="2" required
                                  placeholder="Jelaskan singkat jalannya acara atau jumlah peserta (1-2 kalimat)..."
                                  class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a] transition">
                            Simpan & Tampilkan di Web
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Kegiatan Tersimpan --}}
            @if($activities->isEmpty())
                <div class="bg-white p-12 rounded-2xl border border-slate-200 text-center">
                    <p class="text-slate-600 font-medium">Belum ada dokumentasi kegiatan yang diunggah.</p>
                    <p class="text-xs text-slate-400 mt-1">Gunakan form di atas untuk menambahkan kegiatan beserta foto contohnya.</p>
                </div>
            @else
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($activities as $activity)
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="aspect-video w-full bg-slate-100 overflow-hidden">
                                    <img src="{{ {{ str_starts_with($activity->photo, 'http') ? $activity->photo : asset($activity->photo) }} }}" alt="{{ $activity->title }}" class="w-full h-full object-cover">
                                </div>
                                <div class="p-5">
                                    <div class="flex items-center justify-between gap-2 text-xs mb-2">
                                        <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-[#082454] font-semibold">
                                            {{ $activity->category }}
                                        </span>
                                        <span class="text-slate-400 font-medium">
                                            {{ $activity->event_date->format('d M Y') }}
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-slate-900 text-base leading-snug">{{ $activity->title }}</h4>
                                    @if($activity->location)
                                        <p class="text-xs font-medium text-slate-500 mt-1">{{ $activity->location }}</p>
                                    @endif
                                    <p class="text-sm text-slate-600 mt-2.5 leading-relaxed">{{ $activity->description }}</p>
                                </div>
                            </div>

                            <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[11px] text-slate-400">Oleh {{ $activity->uploader->name ?? 'Admin' }}</span>
                                <form action="{{ route('activities.destroy', $activity) }}" method="POST"
                                      onsubmit="return confirm('Hapus dokumentasi kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
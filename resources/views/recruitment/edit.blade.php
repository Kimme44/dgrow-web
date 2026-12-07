<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-[#082454] leading-tight">
                    Pengaturan Open Recruitment Pengurus
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Atur status pendaftaran per batch, divisi yang dibuka, serta tautan Google Form pelamar
                </p>
            </div>
            <div>
                @if($recruitment && $recruitment->is_open)
                    <span class="px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                        Status: Pendaftaran Dibuka
                    </span>
                @else
                    <span class="px-3.5 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">
                        Status: Pendaftaran Ditutup
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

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

            <form action="{{ route('recruitment.update') }}" method="POST" class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                @csrf
                @method('PUT')

                {{-- Saklar Buka / Tutup Rekrutmen --}}
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Tampilkan Section Open Recruitment di Halaman Depan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Matikan centang ini jika periode pendaftaran sudah ditutup agar link Google Form tidak lagi tampil.</p>
                    </div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer shrink-0">
                        <input type="checkbox" name="is_open" value="1"
                               @checked(old('is_open', $recruitment?->is_open ?? false))
                               class="w-5 h-5 rounded border-slate-300 text-[#082454] focus:ring-[#082454]">
                        <span class="text-sm font-bold text-[#082454]">Buka Pendaftaran</span>
                    </label>
                </div>

                {{-- Judul Batch & Deadline --}}
                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Batch Rekrutmen *</label>
                        <input type="text" name="batch_title" required
                               value="{{ old('batch_title', $recruitment?->batch_title ?? 'Open Recruitment Pengurus DGROW') }}"
                               placeholder="Contoh: Open Recruitment Pengurus DGROW Batch 2"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Pendaftaran (Opsional)</label>
                        <input type="date" name="deadline"
                               value="{{ old('deadline', $recruitment?->deadline?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                    </div>
                </div>

                {{-- Link Google Form --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Link Google Form Pendaftaran *</label>
                    <input type="url" name="gform_url" required
                           value="{{ old('gform_url', $recruitment?->gform_url) }}"
                           placeholder="https://forms.gle/..."
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                    <p class="text-[11px] text-slate-400 mt-1">Gunakan URL pendek Google Form agar tombol pendaftaran langsung mengarah ke formulir aktif.</p>
                </div>

                {{-- Deskripsi Singkat --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Ajakan Bergabung *</label>
                    <textarea name="description" rows="3" required
                              class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">{{ old('description', $recruitment?->description ?? 'Kesempatan bergabung menjadi bagian dari tim penggerak DGROW Community untuk mengasah pengalaman organisasi, memperluas relasi, dan membangun portofolio nyata dalam penyelenggaraan workshop kepemudaan.') }}</textarea>
                </div>

                {{-- Pilihan Divisi yang Dibuka --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Divisi yang Dibuka pada Batch Ini</label>
                    @php
                        $selectedDivisions = old('divisions', $recruitment?->divisions ?? array_keys($availableDivisions));
                    @endphp
                    <div class="grid sm:grid-cols-2 gap-3">
                        @foreach($availableDivisions as $divName => $divDesc)
                            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-[#082454]/40 cursor-pointer">
                                <input type="checkbox" name="divisions[]" value="{{ $divName }}"
                                       @checked(in_array($divName, $selectedDivisions))
                                       class="mt-0.5 rounded border-slate-300 text-[#082454] focus:ring-[#082454]">
                                <div>
                                    <span class="block text-sm font-bold text-slate-900">{{ $divName }}</span>
                                    <span class="block text-xs text-slate-500 mt-0.5">{{ $divDesc }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Kualifikasi & Benefit (1 baris = 1 poin) --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kualifikasi & Benefit (Pisahkan tiap poin dengan baris baru / Enter)</label>
                    <textarea name="requirements" rows="4"
                              class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">{{ old('requirements', $recruitment?->requirements ?? "Mahasiswa aktif yang memiliki minat di bidang pengembangan generasi muda & edukasi.\nBerkomitmen aktif berkolaborasi dalam tim selama satu periode kepengurusan.\nMendapatkan pengalaman langsung mengelola proyek workshop & portofolio kegiatan.\nRelasi jejaring bersama praktisi, narasumber, dan institusi mitra.") }}</textarea>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a] transition">
                        Simpan Pengaturan Rekrutmen
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
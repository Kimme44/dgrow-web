<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-[#082454] leading-tight">
                    Kelola Akun Pengurus DGROW
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Buat akun login untuk anggota divisi agar dapat mengakses portal dokumen internal
                </p>
            </div>
        </div>
    </x-slot>

    <div x-data="{
            isResetOpen: false,
            resetTarget: { id: '', name: '' }
         }"
         class="py-8">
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

            {{-- Form Tambah Akun Pengurus --}}
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="font-bold text-slate-900 text-sm mb-4">Tambah Akun Pengurus Baru</h3>
                <form action="{{ route('users.store') }}" method="POST" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama pengurus"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@dgrow.id"
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Divisi / Jabatan *</label>
                        <select name="division" required
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                            @foreach($divisions as $division)
                                <option value="{{ $division }}">{{ $division }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hak Akses *</label>
                        <select name="role" required
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                            <option value="member">Member (Lihat Dokumen)</option>
                            <option value="admin">Admin (Kelola Semua)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password Awal *</label>
                        <input type="text" name="password" value="dgrow2026" required
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a] transition">
                            + Buat Akun
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tabel Daftar Pengurus --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 uppercase">
                            <th class="py-3.5 px-6">Nama</th>
                            <th class="py-3.5 px-6">Email</th>
                            <th class="py-3.5 px-6">Divisi / Jabatan</th>
                            <th class="py-3.5 px-6">Role</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $user->name }}</td>
                                <td class="py-3.5 px-6 text-slate-600">{{ $user->email }}</td>
                                <td class="py-3.5 px-6 text-slate-700">{{ $user->division ?? '-' }}</td>
                                <td class="py-3.5 px-6">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-[#082454] text-white' : 'bg-blue-50 text-[#082454]' }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    @if(auth()->id() !== $user->id)
                                        <div class="inline-flex items-center justify-end gap-3">
                                            <button type="button"
                                                    @click="
                                                        resetTarget = {{ Js::from(['id' => $user->id, 'name' => $user->name]) }};
                                                        isResetOpen = true;
                                                    "
                                                    class="text-xs font-semibold text-[#082454] hover:underline">
                                                Reset Password
                                            </button>

                                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                  onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Akun Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Modal Reset Password Pengurus --}}
            <div x-show="isResetOpen" style="display: none;"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 px-4">
                <div @click.away="isResetOpen = false" class="bg-white w-full max-w-md rounded-2xl border border-slate-200 p-6 shadow-xl">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h3 class="font-bold text-base text-[#082454]">
                            Reset Password: <span x-text="resetTarget.name"></span>
                        </h3>
                        <button type="button" @click="isResetOpen = false" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                    </div>

                    <form x-bind:action="'/users/' + resetTarget.id + '/reset-password'" method="POST" class="mt-4 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (Minimal 6 karakter) *</label>
                            <input type="text" name="new_password" required minlength="6"
                                   placeholder="Masukkan password baru pengurus"
                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-[#082454] focus:ring-[#082454]">
                        </div>

                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" @click="isResetOpen = false"
                                    class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a]">
                                Simpan Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
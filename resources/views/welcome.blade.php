<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DGROW — Digital Growth Community</title>
    <meta name="description" content="DGROW (Digital Growth) Community merupakan komunitas pengembangan generasi muda yang berfokus pada peningkatan soft skill dan hard skill secara edukatif, interaktif, dan kolaboratif.">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/Logo-Navy.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/Logo-Navy.png') }}">

    {{-- Open Graph / Preview Link saat dibagikan ke WhatsApp & Sosial Media --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="DGROW — Digital Growth Community">
    <meta property="og:description" content="Ruang Tumbuh Generasi Muda yang Kompeten, Kreatif, & Adaptif. Terbuka untuk kolaborasi workshop sekolah, forum remaja, dan mitra institusi.">
    <meta property="og:image" content="{{ asset('images/Logo-Navy.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">

    {{-- Top News Ticker / Running Text --}}
    <style>
        @keyframes dgrowMarquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-100%); }
        }
        .dgrow-ticker-track {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            min-width: 100%;
            animation: dgrowMarquee 32s linear infinite;
        }
        .dgrow-ticker-wrap:hover .dgrow-ticker-track {
            animation-play-state: paused;
        }
    </style>

    @php
        $tickerItems = (isset($announcements) && $announcements->isNotEmpty())
            ? $announcements
            : collect([
                (object)['content' => 'Selamat datang di DGROW (Digital Growth) Community — Ruang Tumbuh Generasi Muda yang Kompeten, Kreatif, & Adaptif.', 'link_url' => null],
                (object)['content' => 'Terbuka untuk kolaborasi Workshop Sekolah (SMA/SMK), Forum Remaja, & Mitra Institusi. Hubungi dgrowcommunity@gmail.com', 'link_url' => 'mailto:dgrowcommunity@gmail.com'],
            ]);
    @endphp

    <div class="bg-[#082454] text-white border-b border-blue-900/60 overflow-hidden">
        <div class="max-w-6xl mx-auto px-6 h-9 flex items-center">
            {{-- Badge Label Kiri --}}
            <div class="relative z-10 bg-[#082454] pr-4 flex items-center gap-2 shrink-0">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-200">Info Terbaru</span>
                <span class="text-white/20">|</span>
            </div>

            {{-- Jalur Teks Berjalan (2 Track agar looping tanpa putus) --}}
            <div class="dgrow-ticker-wrap flex overflow-hidden flex-1 select-none">
                @for($loopTrack = 0; $loopTrack < 2; $loopTrack++)
                    <div class="dgrow-ticker-track gap-10 pr-10 text-xs text-blue-50 font-medium whitespace-nowrap">
                        @foreach($tickerItems as $news)
                            <div class="inline-flex items-center gap-3">
                                @if($news->link_url)
                                    <a href="{{ $news->link_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline">
                                        {{ $news->content }} ↗
                                    </a>
                                @else
                                    <span>{{ $news->content }}</span>
                                @endif
                                <span class="text-blue-300/60">&bull;</span>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>

    {{-- Navbar (Desktop + Mobile Dropdown) --}}
    <header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/Logo-Navy.png') }}"
                     alt="DGROW Logo"
                     style="height: 100px; width: auto;"
                     class="mix-blend-multiply">
            </a>

            {{-- Desktop Menu --}}
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="#tentang" class="hover:text-[#082454] transition">Tentang</a>
                <a href="#visi-misi" class="hover:text-[#082454] transition">Visi & Misi</a>
                <a href="#program" class="hover:text-[#082454] transition">Program</a>
                @if(isset($activities) && $activities->isNotEmpty())
                    <a href="#kegiatan" class="hover:text-[#082454] transition">Kegiatan</a>
                @endif
                <a href="#kolaborasi" class="hover:text-[#082454] transition">Kolaborasi</a>
                <a href="#tim" class="hover:text-[#082454] transition">Tim Kami</a>
                @if(isset($recruitment) && $recruitment->is_open)
                    <a href="#recruitment" class="text-[#082454] font-semibold hover:underline">Rekrutmen</a>
                @endif
            </nav>

            {{-- Desktop Action Button --}}
            <div class="hidden md:block">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-[#082454] text-white text-sm font-medium hover:bg-[#0d357a] transition">
                        Portal Dokumen
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-[#082454] text-white text-sm font-medium hover:bg-[#0d357a] transition">
                        Login Pengurus
                    </a>
                @endauth
            </div>

            {{-- Mobile Hamburger Button --}}
            <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Buka Menu"
                    class="md:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileOpen" style="display: none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Dropdown Panel --}}
        <div x-show="mobileOpen" style="display: none;" @click.away="mobileOpen = false"
             class="md:hidden bg-white border-b border-slate-200 px-6 py-4 space-y-3 shadow-sm">
            <a href="#tentang" @click="mobileOpen = false" class="block py-1 text-sm font-medium text-slate-700 hover:text-[#082454]">Tentang</a>
            <a href="#visi-misi" @click="mobileOpen = false" class="block py-1 text-sm font-medium text-slate-700 hover:text-[#082454]">Visi & Misi</a>
            <a href="#program" @click="mobileOpen = false" class="block py-1 text-sm font-medium text-slate-700 hover:text-[#082454]">Program</a>
            @if(isset($activities) && $activities->isNotEmpty())
                <a href="#kegiatan" @click="mobileOpen = false" class="block py-1 text-sm font-medium text-slate-700 hover:text-[#082454]">Kegiatan</a>
            @endif
            <a href="#kolaborasi" @click="mobileOpen = false" class="block py-1 text-sm font-medium text-slate-700 hover:text-[#082454]">Kolaborasi</a>
            <a href="#tim" @click="mobileOpen = false" class="block py-1 text-sm font-medium text-slate-700 hover:text-[#082454]">Tim Kami</a>
            @if(isset($recruitment) && $recruitment->is_open)
                <a href="#recruitment" @click="mobileOpen = false" class="block py-1 text-sm font-bold text-[#082454]">Open Recruitment</a>
            @endif

            <div class="pt-3 border-t border-slate-100">
                @auth
                    <a href="{{ route('dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#082454] text-white text-sm font-semibold">
                        Portal Dokumen
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#082454] text-white text-sm font-semibold">
                        Login Pengurus
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero & Tentang DGROW --}}
    <section id="tentang" class="py-20 md:py-28 bg-gradient-to-b from-slate-50 to-white">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-blue-50 text-[#082454] text-xs font-semibold tracking-wide uppercase mb-5">
                Digital Growth Community
            </span>
            <h1 class="text-3xl md:text-5xl font-extrabold text-[#082454] tracking-tight leading-tight">
                Ruang Tumbuh Generasi Muda yang Kompeten, Kreatif, & Adaptif
            </h1>
            <p class="mt-6 text-base md:text-lg text-slate-600 leading-relaxed max-w-3xl mx-auto">
                DGROW (Digital Growth) Community merupakan komunitas pengembangan generasi muda yang berfokus pada peningkatan keterampilan, pengetahuan, dan potensi diri melalui kegiatan edukatif, interaktif, dan kolaboratif bagi siswa/i SMA/SMK sederajat, forum remaja, serta komunitas kepemudaan.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="#program" class="px-6 py-3 rounded-lg bg-[#082454] text-white text-sm font-semibold hover:bg-[#0d357a] transition">
                    Lihat Program Kami
                </a>
                <a href="mailto:dgrowcommunity@gmail.com" class="px-6 py-3 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:border-[#082454] hover:text-[#082454] transition">
                    Ajukan Kolaborasi
                </a>
            </div>
        </div>
    </section>

    {{-- Vision & Mission --}}
    <section id="visi-misi" class="py-20 border-t border-slate-100">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-12 gap-10 items-start">
            <div class="md:col-span-5 bg-[#082454] text-white p-8 rounded-2xl">
                <span class="text-xs font-semibold uppercase tracking-widest text-blue-200">Vision</span>
                <h2 class="mt-3 text-2xl font-bold leading-snug">
                    Menjadi komunitas pengembangan generasi muda yang adaptif, inovatif, dan kolaboratif dalam menciptakan ruang pertumbuhan untuk membangun generasi yang kompeten, kreatif, dan siap menghadapi tantangan masa depan.
                </h2>
            </div>

            <div class="md:col-span-7">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#082454]">Mission</span>
                <h2 class="mt-2 text-2xl font-bold text-slate-900 mb-6">Langkah Strategis DGROW</h2>
                <ul class="space-y-4">
                    @foreach([
                        'Menyediakan ruang pembelajaran yang relevan dan adaptif bagi generasi muda.',
                        'Mengembangkan soft skill dan hard skill melalui kegiatan edukatif dan aplikatif.',
                        'Mendorong eksplorasi potensi, kompetensi, dan kepercayaan diri generasi muda.',
                        'Membangun kolaborasi strategis dengan berbagai institusi dan komunitas.',
                        'Menciptakan ekosistem pembelajaran yang inovatif, inklusif, dan berkelanjutan.'
                    ] as $index => $mission)
                        <li class="flex items-start gap-4 p-4 rounded-xl border border-slate-100 bg-slate-50/60">
                            <span class="flex-shrink-0 w-7 h-7 rounded-lg bg-[#082454] text-white text-xs font-bold flex items-center justify-center">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-slate-700 text-sm md:text-base">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Our Programs --}}
    <section id="program" class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="max-w-6xl mx-auto px-6">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#082454]">Our Programs</span>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">Pilar Program Pengembangan</h2>
                <p class="mt-3 text-slate-600 text-sm md:text-base">
                    Penyelenggaraan workshop dan seminar yang mengangkat topik pengembangan <em>soft skill</em> maupun <em>hard skill</em>.
                </p>
            </div>

            <div class="mt-12 grid md:grid-cols-3 gap-6">
                <div class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                    <h3 class="text-lg font-bold text-[#082454]">Workshop Sekolah</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600 list-disc list-inside">
                        <li>Menyediakan seluruh kebutuhan program workshop untuk siswa/i SMA/SMK.</li>
                        <li>Menyediakan narasumber kompeten untuk program workshop.</li>
                        <li>Berfokus pada pengembangan <em>soft skill</em> dan <em>hard skill</em> siswa/i SMA/SMK.</li>
                    </ul>
                </div>

                <div class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                    <h3 class="text-lg font-bold text-[#082454]">Workshop Forum / Komunitas Remaja</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600 list-disc list-inside">
                        <li>Program pengembangan potensi dan kompetensi generasi muda.</li>
                        <li>Pelatihan <em>public speaking</em>, <em>teamwork</em>, <em>leadership</em>, dan <em>creative thinking</em>.</li>
                        <li>Workshop keterampilan praktis yang interaktif, aplikatif, dan sesuai kebutuhan komunitas.</li>
                    </ul>
                </div>

                <div class="bg-white p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                    <h3 class="text-lg font-bold text-[#082454]">Kolaborasi dengan Mitra / Brand / Institusi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600 list-disc list-inside">
                        <li>Kolaborasi program edukatif bersama institusi pendidikan, komunitas, dan mitra strategis.</li>
                        <li>Pengembangan kegiatan berbasis kebutuhan dan tujuan kolaborasi.</li>
                        <li>Penyediaan narasumber, fasilitator, serta konsep kegiatan yang kreatif dan relevan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Our Activities (Otomatis muncul setelah ada data kegiatan di dashboard) --}}
    @if(isset($activities) && $activities->isNotEmpty())
        <section id="kegiatan" class="py-20 bg-white border-t border-slate-100">
            <div class="max-w-6xl mx-auto px-6">
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#082454]">Our Activities</span>
                    <h2 class="mt-2 text-3xl font-bold text-slate-900">Dokumentasi Kegiatan</h2>
                    <p class="mt-3 text-slate-600 text-sm md:text-base">
                        Rekam jejak pelaksanaan workshop, pelatihan, dan kolaborasi edukatif bersama generasi muda.
                    </p>
                </div>

                <div class="mt-12 grid md:grid-cols-3 gap-6">
                    @foreach($activities as $activity)
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col justify-between hover:border-[#082454]/40 transition">
                            <div>
                                <div class="aspect-video w-full bg-slate-100 overflow-hidden">
                                    <img src="{{ {{ str_starts_with($activity->photo, 'http') ? $activity->photo : asset($activity->photo) }} }}"
                                         alt="{{ $activity->title }}"
                                         class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                </div>

                                <div class="p-6">
                                    <div class="flex items-center justify-between gap-2 text-xs mb-3">
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-[#082454] font-semibold">
                                            {{ $activity->category }}
                                        </span>
                                        <span class="text-slate-400 font-medium">
                                            {{ $activity->event_date->format('d M Y') }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-bold text-slate-900 leading-snug">
                                        {{ $activity->title }}
                                    </h3>

                                    @if($activity->location)
                                        <p class="text-xs font-semibold text-[#082454] mt-1.5">
                                            {{ $activity->location }}
                                        </p>
                                    @endif

                                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                                        {{ $activity->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Partnership & Collaboration --}}
    <section id="kolaborasi" class="py-20 border-t border-slate-100">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#082454]">Partnership & Collaboration</span>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">Bentuk Kerja Sama Strategis</h2>
            </div>

            <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['title' => 'Educational Programs', 'desc' => 'Kolaborasi penyelenggaraan workshop, seminar, dan pelatihan.'],
                    ['title' => 'Knowledge Sharing', 'desc' => 'Berbagi pengetahuan dan pengalaman bersama praktisi, profesional, serta narasumber.'],
                    ['title' => 'Strategic Partnership', 'desc' => 'Kerja sama dalam pengembangan program edukatif yang berkelanjutan.'],
                    ['title' => 'Creative Collaboration', 'desc' => 'Pengembangan kegiatan inovatif yang mendukung potensi dan kreativitas generasi muda.'],
                ] as $item)
                    <div class="p-6 rounded-2xl border border-slate-200 bg-white">
                        <h3 class="font-bold text-[#082454] text-base">{{ $item['title'] }}</h3>
                        <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Our Team --}}
    <section id="tim" class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#082454]">Our Team</span>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">Struktur Kepengurusan DGROW</h2>
            </div>

            {{-- Core Leadership --}}
            <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- CEO: Fadil Arsandi (Placeholder foto sementara) --}}
                <div class="bg-white p-6 rounded-2xl border border-slate-200 text-center">
                    <div class="w-24 h-24 mx-auto rounded-full bg-[#082454] text-white flex items-center justify-center text-2xl font-bold">
                        {{-- Ganti div ini dengan tag <img> saat foto Fadil sudah tersedia --}}
                        FA
                    </div>
                    <h3 class="mt-4 font-bold text-slate-900">Fadil Arsandi</h3>
                    <span class="inline-block mt-1 px-3 py-0.5 rounded-full bg-blue-50 text-[#082454] text-xs font-semibold">CEO</span>
                </div>

                @foreach([
                    ['name' => 'Fatdya Desmara', 'role' => 'COO', 'photo' => 'images/team/fatdya bg.png', 'initials' => 'FD'],
                    ['name' => 'Alfa Henokh', 'role' => 'CAO', 'photo' => 'images/team/alfa bg.png', 'initials' => 'AH'],
                    ['name' => 'Nabila Putri', 'role' => 'CFO', 'photo' => 'images/team/bila bg.png', 'initials' => 'NP'],
                ] as $leader)
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 text-center">
                        <div class="w-24 h-24 mx-auto rounded-full bg-slate-100 overflow-hidden flex items-center justify-center text-xl font-bold text-[#082454]">
                            <img src="{{ asset($leader['photo']) }}" alt="{{ $leader['name'] }}" class="w-full h-full object-cover"
                                 onerror="this.style.display='none'; this.parentElement.innerText='{{ $leader['initials'] }}';">
                        </div>
                        <h3 class="mt-4 font-bold text-slate-900">{{ $leader['name'] }}</h3>
                        <span class="inline-block mt-1 px-3 py-0.5 rounded-full bg-blue-50 text-[#082454] text-xs font-semibold">{{ $leader['role'] }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Departments --}}
            <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach([
                    'Event Department',
                    'Facilities Department',
                    'Communication Department',
                    'Social Media Specialist',
                    'Creative & Documentation Department',
                ] as $dept)
                    <div class="bg-[#082454] text-white px-4 py-4 rounded-xl text-center text-sm font-semibold flex items-center justify-center">
                        {{ $dept }}
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Open Recruitment (Tampil hanya saat status dibuka di dashboard Admin) --}}
    @if(isset($recruitment) && $recruitment->is_open)
        <section id="recruitment" class="py-20 bg-white border-t border-slate-100">
            <div class="max-w-6xl mx-auto px-6">
                <div class="rounded-3xl border border-slate-200 bg-slate-50/70 p-8 md:p-12">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-8 border-b border-slate-200/80">
                        <div class="max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2.5 mb-3">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wide">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                    Open Recruitment
                                </span>
                                @if($recruitment->deadline)
                                    <span class="px-3 py-1 rounded-full bg-blue-50 text-[#082454] text-xs font-semibold">
                                        Batas Pendaftaran: {{ $recruitment->deadline->format('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-2xl md:text-3xl font-extrabold text-[#082454]">
                                {{ $recruitment->batch_title }}
                            </h2>
                            <p class="mt-3 text-sm md:text-base text-slate-600 leading-relaxed">
                                {{ $recruitment->description }}
                            </p>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ $recruitment->gform_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-xl bg-[#082454] text-white text-sm font-bold hover:bg-[#0d357a] transition shadow-sm w-full lg:w-auto">
                                Daftar Sekarang (Google Form) ↗
                            </a>
                        </div>
                    </div>

                    <div class="mt-8 grid lg:grid-cols-12 gap-8">
                        {{-- Divisi yang Dibuka --}}
                        @if(!empty($recruitment->divisions))
                            <div class="lg:col-span-7">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-[#082454] mb-4">
                                    Divisi yang Dibuka
                                </h3>
                                <div class="grid sm:grid-cols-2 gap-3.5">
                                    @foreach($recruitment->divisions as $divName)
                                        <div class="bg-white p-4 rounded-xl border border-slate-200/90">
                                            <h4 class="font-bold text-slate-900 text-sm">{{ $divName }}</h4>
                                            @if(isset(\App\Models\Recruitment::DIVISIONS[$divName]))
                                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                                    {{ \App\Models\Recruitment::DIVISIONS[$divName] }}
                                                </p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Kualifikasi & Benefit --}}
                        @if($recruitment->requirements)
                            <div class="{{ !empty($recruitment->divisions) ? 'lg:col-span-5' : 'lg:col-span-12' }}">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-[#082454] mb-4">
                                    Kualifikasi & Benefit
                                </h3>
                                <div class="bg-white p-6 rounded-2xl border border-slate-200/90">
                                    <ul class="space-y-3 text-sm text-slate-600">
                                        @foreach(array_filter(preg_split('/\r\n|\r|\n/', $recruitment->requirements)) as $point)
                                            <li class="flex items-start gap-2.5">
                                                <span class="text-[#082454] font-bold mt-0.5">&#10003;</span>
                                                <span>{{ trim($point) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Footer --}}
    <footer class="bg-[#082454] text-white pt-14 pb-8 border-t border-blue-900/50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/15">
                
                {{-- Kolom 1: Brand & Deskripsi --}}
                <div class="md:col-span-5 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('images/Logo-White.png') }}"
                             alt="DGROW Logo"
                             style="height: 180px; width: auto;">
                    </a>
                    <p class="text-sm text-blue-100/90 leading-relaxed max-w-sm">
                        <strong class="text-white">DGROW (Digital Growth) Community</strong> — Ruang pertumbuhan generasi muda yang adaptif, inovatif, dan kolaboratif melalui program edukatif serta pengembangan <em>soft skill</em> maupun <em>hard skill</em>.
                    </p>
                </div>

                {{-- Kolom 2: Navigasi --}}
                <div class="md:col-span-2 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-blue-200">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm text-blue-100">
                        <li><a href="#tentang" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#visi-misi" class="hover:text-white transition">Visi & Misi</a></li>
                        <li><a href="#program" class="hover:text-white transition">Program</a></li>
                        @if(isset($activities) && $activities->isNotEmpty())
                            <li><a href="#kegiatan" class="hover:text-white transition">Kegiatan</a></li>
                        @endif
                        <li><a href="#kolaborasi" class="hover:text-white transition">Kolaborasi</a></li>
                        <li><a href="#tim" class="hover:text-white transition">Tim Kami</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Fokus Program --}}
                <div class="md:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-blue-200">Program Utama</h4>
                    <ul class="space-y-2.5 text-sm text-blue-100">
                        <li><a href="#program" class="hover:text-white transition">Workshop Sekolah (SMA/SMK)</a></li>
                        <li><a href="#program" class="hover:text-white transition">Workshop Forum Remaja</a></li>
                        <li><a href="#kolaborasi" class="hover:text-white transition">Kolaborasi Mitra & Institusi</a></li>
                        <li>
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-white font-medium hover:underline">
                                    Portal Internal Pengurus &rarr;
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-white font-medium hover:underline">
                                    Portal Internal Pengurus &rarr;
                                </a>
                            @endauth
                        </li>
                    </ul>
                </div>

                {{-- Kolom 4: Kontak & Sosial Media --}}
                <div class="md:col-span-2 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-blue-200">Hubungi Kami</h4>
                    <ul class="space-y-2.5 text-sm text-blue-100">
                        <li>
                            <span class="block text-xs text-blue-300">Instagram</span>
                            <a href="https://instagram.com/dgrow.in" target="_blank" rel="noopener noreferrer" class="font-medium text-white hover:underline">
                                @dgrow.in
                            </a>
                        </li>
                        <li>
                            <span class="block text-xs text-blue-300">Email Resmi</span>
                            <a href="mailto:dgrowcommunity@gmail.com" class="font-medium text-white hover:underline break-all">
                                dgrowcommunity@gmail.com
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- Baris Bawah: Copyright --}}
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-blue-200/80">
                <p>&copy; {{ date('Y') }} DGROW Community. All rights reserved.</p>
                <p>Digital Growth — Empowering Youth Potential.</p>
            </div>
        </div>
    </footer>

</body>
</html>
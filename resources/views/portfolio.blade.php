<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - {{ $profile->name ?? 'Immanuel Theodore' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-slate-100 font-sans antialiased">

    <!-- Navigation -->
    <nav class="fixed top-0 w-full bg-slate-900/80 backdrop-blur-md z-50 border-b border-slate-800">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-xl font-bold text-teal-400">IT.</a>
            <div class="space-x-6 text-sm font-medium">
                <a href="#about" class="hover:text-teal-400 transition">Tentang</a>
                <a href="#education" class="hover:text-teal-400 transition">Pendidikan</a>
                <a href="#projects" class="hover:text-teal-400 transition">Proyek & Pengalaman</a>
                <a href="#skills" class="hover:text-teal-400 transition">Keahlian</a>
                <a href="#contact" class="hover:text-teal-400 transition">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="about" class="min-h-screen flex items-center pt-20 px-6">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-teal-400 font-semibold tracking-wider">Halo, Saya</span>
                <h1 class="text-5xl font-extrabold mt-2 mb-4 leading-tight">{{ $profile->name ?? 'Immanuel Theodore' }}</h1>
                <p class="text-xl text-slate-400 mb-6">{{ $profile->tagline ?? '' }}</p>
                <div class="flex gap-4">
                    <a href="#contact" class="px-6 py-3 bg-teal-500 hover:bg-teal-600 font-semibold rounded-lg text-slate-900 transition">Hubungi Saya</a>
                    <a href="#projects" class="px-6 py-3 border border-slate-700 hover:border-teal-400 font-semibold rounded-lg transition">Lihat Karya</a>
                </div>
            </div>
            <div class="bg-slate-800/50 p-6 rounded-2xl border border-slate-700">
                <h3 class="text-lg font-semibold mb-4 text-teal-400">Sekilas Tentang Saya</h3>
                <p class="text-slate-300 leading-relaxed mb-6">{{ $profile->about ?? '' }}</p>
                <div class="space-y-2 text-sm text-slate-400">
                    <p><i class="fa-solid fa-location-dot w-6 text-teal-400"></i> {{ $profile->address ?? '' }}</p>
                    <p><i class="fa-solid fa-cake-candles w-6 text-teal-400"></i> {{ $profile->birth_place ?? '' }}, {{ isset($profile->birth_date) ? \Carbon\Carbon::parse($profile->birth_date)->translatedFormat('d F Y') : '' }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pendidikan Section -->
    <section id="education" class="py-20 px-6 bg-slate-800/30">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold mb-12 text-center">Riwayat <span class="text-teal-400">Pendidikan</span></h2>
            <div class="space-y-8">
                @foreach($educations as $edu)
                <div class="relative pl-8 border-l-2 border-teal-500/30">
                    <div class="absolute -left-[9px] top-0 w-4 h-4 bg-teal-400 rounded-full"></div>
                    <div class="bg-slate-800 p-6 rounded-xl border border-slate-700">
                        <span class="text-sm font-semibold text-teal-400">{{ $edu->start_year }} - {{ $edu->end_year }}</span>
                        <h3 class="text-xl font-bold mt-1">{{ $edu->institution }}</h3>
                        <p class="text-slate-400 mt-1">{{ $edu->major }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Proyek Section -->
    <section id="projects" class="py-20 px-6">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-12 text-center">Pengalaman & <span class="text-teal-400">Proyek</span></h2>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($projects as $project)
                <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 hover:border-teal-500/50 transition flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold">{{ $project->title }}</h3>
                            <i class="fa-solid fa-laptop-code text-teal-400 text-xl"></i>
                        </div>
                        <p class="text-slate-300 text-sm leading-relaxed mb-6">{{ $project->description }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(', ', $project->tech_stack) as $tech)
                        <span class="px-3 py-1 bg-teal-950 text-teal-300 text-xs rounded-full border border-teal-800">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Keahlian & Sertifikasi -->
    <section id="skills" class="py-20 px-6 bg-slate-800/30">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-bold mb-12 text-center">Keahlian & <span class="text-teal-400">Sertifikasi</span></h2>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($skills as $skill)
                <div class="bg-slate-800 p-6 rounded-xl border border-slate-700 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-teal-400 uppercase tracking-wider font-semibold">{{ $skill->category }}</span>
                        <h4 class="text-lg font-medium mt-1">{{ $skill->name }}</h4>
                    </div>
                    <i class="fa-solid fa-circle-check text-teal-400"></i>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="contact" class="py-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-4">Mari <span class="text-teal-400">Bekerja Sama</span></h2>
            <p class="text-slate-400 mb-12">Jangan ragu untuk menghubungi saya untuk kolaborasi atau peluang kerja.</p>
            <div class="grid md:grid-cols-3 gap-6">
                <a href="mailto:{{ $profile->email ?? '' }}" class="p-6 bg-slate-800 rounded-xl border border-slate-700 hover:border-teal-400 transition">
                    <i class="fa-solid fa-envelope text-3xl text-teal-400 mb-3"></i>
                    <h4 class="font-semibold text-slate-300">Email</h4>
                    <p class="text-sm text-slate-400 mt-1">{{ $profile->email ?? '' }}</p>
                </a>
                <a href="tel:{{ $profile->phone ?? '' }}" class="p-6 bg-slate-800 rounded-xl border border-slate-700 hover:border-teal-400 transition">
                    <i class="fa-solid fa-phone text-3xl text-teal-400 mb-3"></i>
                    <h4 class="font-semibold text-slate-300">Telepon / WA</h4>
                    <p class="text-sm text-slate-400 mt-1">{{ $profile->phone ?? '' }}</p>
                </a>
                <a href="https://instagram.com/mehxdit" target="_blank" class="p-6 bg-slate-800 rounded-xl border border-slate-700 hover:border-teal-400 transition">
                    <i class="fa-brands fa-instagram text-3xl text-teal-400 mb-3"></i>
                    <h4 class="font-semibold text-slate-300">Instagram</h4>
                    <p class="text-sm text-slate-400 mt-1">{{ $profile->instagram ?? '' }}</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 border-t border-slate-800 text-center text-slate-500 text-sm">
        <p>&copy; {{ date('Y') }} {{ $profile->name ?? 'Immanuel Theodore' }}. Dibuat dengan Framework Laravel.</p>
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Portfolio - {{ $profileData['name'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { brand: '#6366f1' },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        }
                    }
                }
            }
        }

        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        }

        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .dark-gradient {
            background: radial-gradient(circle at 50% -20%, rgba(99, 102, 241, 0.15), transparent),
                        radial-gradient(circle at 0% 100%, rgba(14, 165, 233, 0.1), transparent);
        }

        .reveal { opacity: 0; transform: translateY(40px); transition: all 0.9s cubic-bezier(0.17, 0.55, 0.55, 1); }
        .reveal.active { opacity: 1; transform: translateY(0); }
        
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .dark .glass { background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>

<body class="bg-[#f8fafc] dark:bg-[#030712] text-slate-900 dark:text-slate-100 transition-colors duration-500 overflow-x-hidden">
    
    @php
    // DATA PENGALAMAN TETAP SESUAI ASLINYA
    $myExperiences = [
        [
            'role' => 'BAGIAN PENDIDIKAN', 
            'company' => 'PP AL-QURAN QIROATUSSABAH KUDANG',
            'period' => '2024 - 2025',
            'location' => 'Garut',
            'description' => 'Memastikan Kegiatan Belajar Mengajar terus berjalan dengan mengintegrasikan kurikulum agama dan umum.',
            'tasks' => ['Membangun karakter para santri', 'Manajemen waktu dan kemandirian', 'Kepemimpinan dalam organisasi santri']
        ],
        [
            'role' => 'BAGIAN KEUANGAN', 
            'company' => 'PONDOK MODERN DARUSSALAM GONTOR',
            'period' => '2023 - 2024',
            'location' => 'Ponorogo',
            'description' => 'Bertanggung jawab atas manajemen arus kas organisasi, termasuk penyusunan anggaran kegiatan dan pelaporan keuangan secara transparan.',
            'tasks' => ['Penyusunan Rencana Anggaran Biaya (RAB)', 'Monitoring arus kas harian', 'Verifikasi bukti transaksi dan LPJ']
        ]
    ];
    @endphp

    <div class="fixed inset-0 dark-gradient pointer-events-none -z-10"></div>
    <div class="fixed top-20 left-10 w-72 h-72 bg-brand/10 rounded-full blur-[120px] animate-pulse-slow -z-10"></div>
    <div class="fixed bottom-20 right-10 w-96 h-96 bg-cyan-500/10 rounded-full blur-[150px] animate-float -z-10"></div>

    <nav class="fixed w-full z-50 top-6 px-6">
        <div class="max-w-5xl mx-auto flex justify-between items-center glass px-6 py-3 rounded-full shadow-2xl">
            <div class="text-xl font-black tracking-tighter uppercase italic">
                {{ explode(' ', $profileData['name'])[0] }}<span class="text-brand">.</span>
            </div>
            
            <div class="hidden md:flex items-center space-x-8 text-[11px] font-bold uppercase tracking-[0.2em]">
                <a href="#home" class="hover:text-brand transition-all">Beranda</a>
                <a href="#portfolio" class="hover:text-brand transition-all">Portfolio</a>
                <a href="#experience" class="hover:text-brand transition-all">Pengalaman</a>
                
                <button onclick="toggleTheme()" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 transition-transform active:scale-90">
                    <i class="fa-solid fa-moon dark:hidden text-slate-600"></i>
                    <i class="fa-solid fa-sun hidden dark:block text-brand"></i>
                </button>

                <a href="#contact" class="bg-slate-900 dark:bg-brand text-white px-6 py-2.5 rounded-full hover:scale-105 transition-all shadow-lg active:scale-95">Kontak</a>
            </div>
        </div>
    </nav>

    <header id="home" class="relative pt-60 pb-32 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-16 lg:gap-24">
            <div class="md:w-3/5 text-center md:text-left space-y-10 order-2 md:order-1 reveal">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass border-brand/20 text-brand text-[10px] font-black uppercase tracking-widest shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand"></span>
                    </span>
                    {{ $profileData['tag'] }}
                </div>
                <h1 class="text-6xl lg:text-8xl font-black leading-[0.9] tracking-tighter">
                    {{ $profileData['title'] }} <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand via-indigo-500 to-cyan-500">
                        {{ $profileData['name'] }}
                    </span>
                </h1>
                <p class="text-lg md:text-xl text-slate-500 dark:text-slate-400 max-w-xl leading-relaxed mx-auto md:mx-0 font-medium">
                    {{ $profileData['description'] }}
                </p>
                <div class="flex flex-wrap justify-center md:justify-start gap-6 pt-4">
                    <a href="#portfolio" class="px-10 py-5 bg-slate-900 dark:bg-brand text-white rounded-2xl font-black shadow-[0_20px_50px_rgba(99,102,241,0.3)] transition-all hover:-translate-y-2 hover:brightness-110">Pendidikan</a>
                    <a href="#experience" class="px-10 py-5 glass rounded-2xl font-black transition-all hover:-translate-y-2">Riwayat organisasi</a>
                </div>
            </div>

            <div class="md:w-2/5 flex justify-center order-1 md:order-2 reveal">
                <div class="relative group animate-float">
                    <div class="absolute -inset-4 bg-gradient-to-r from-brand to-cyan-400 rounded-[4rem] blur-2xl opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                    <div class="relative w-80 h-80 md:w-[400px] md:h-[400px] rounded-[3.5rem] overflow-hidden border-[12px] border-white dark:border-slate-800 shadow-2xl">
                        <img src="{{ $profileData['image'] }}" class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition duration-1000 group-hover:scale-105" alt="{{ $profileData['name'] }}">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="portfolio" class="py-32 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-6 reveal">
                <div>
                    <h2 class="text-5xl font-black tracking-tight mb-4">Portfolio</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-lg">Beberapa jenjang pendidikan saya.</p>
                </div>
                <div class="h-[1px] flex-grow mx-10 bg-slate-200 dark:bg-slate-800 hidden lg:block"></div>
                <a href="#" class="group text-brand font-bold text-sm tracking-widest uppercase">Lihat Semua <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-2 transition"></i></a>
            </div>

            <div class="bento-grid">
                @foreach ($profileData['portfolios'] as $portfolio)
                <div class="reveal glass rounded-[2.5rem] overflow-hidden hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)] transition-all duration-700 group flex flex-col h-full border-none">
                    <div class="aspect-video overflow-hidden m-3 rounded-[2rem] relative">
                        <img src="{{ $portfolio['image'] }}" class="w-full h-full object-cover transition duration-1000 group-hover:scale-110" alt="{{ $portfolio['title'] }}">
                        <div class="absolute inset-0 bg-brand/60 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                            <span class="bg-white text-brand px-6 py-3 rounded-full font-bold scale-90 group-hover:scale-100 transition-transform">Lihat Detail</span>
                        </div>
                    </div>
                    <div class="p-8 pt-4 flex flex-col flex-grow">
                        <span class="text-[10px] font-black text-brand uppercase tracking-[0.3em]">{{ $portfolio['category'] }}</span>
                        <h3 class="text-2xl font-bold mt-2 mb-4 tracking-tight">{{ $portfolio['title'] }}</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 leading-relaxed flex-grow line-clamp-3">{{ $portfolio['description'] }}</p>
                        <div class="flex flex-wrap gap-2 pt-6 border-t border-slate-100 dark:border-slate-800/50">
                            @foreach ($portfolio['tags'] as $tag)
                                <span class="px-3 py-1 bg-white dark:bg-slate-800 shadow-sm text-slate-500 dark:text-slate-400 text-[9px] font-black rounded-lg uppercase tracking-widest">#{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="experience" class="py-32 px-6 bg-slate-900/[0.02] dark:bg-white/[0.01]">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-20 reveal">
                <h2 class="text-5xl font-black tracking-tight mb-4">Pengalaman Organisasi</h2>
                <p class="text-slate-500 dark:text-slate-400">Beberapa pengalaman Organisasi di setiap pendidikan.</p>
            </div>

            <div class="space-y-6">
                @foreach ($myExperiences as $exp)
                <div class="reveal glass p-8 md:p-10 rounded-[2.5rem] group hover:bg-brand dark:hover:bg-brand transition-all duration-500">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 rounded-2xl bg-brand/10 text-brand flex items-center justify-center text-xl group-hover:bg-white group-hover:text-brand transition-colors shadow-inner">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold tracking-tight group-hover:text-white transition-colors">{{ $exp['role'] }}</h3>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-brand dark:text-indigo-400 font-bold group-hover:text-white/80 transition-colors">{{ $exp['company'] }}</p>
                                    <span class="hidden md:block text-slate-300 dark:text-slate-600 group-hover:text-white/50">•</span>
                                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400 group-hover:text-white/70 italic">{{ $exp['location'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="md:text-right">
                            <span class="px-4 py-2 rounded-full glass text-slate-500 dark:text-slate-400 text-[10px] font-black uppercase tracking-widest group-hover:bg-white/20 group-hover:text-white border-none">
                                {{ $exp['period'] }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-800/50 group-hover:border-white/20">
                        <p class="text-slate-500 dark:text-slate-400 group-hover:text-white/90 leading-relaxed font-medium mb-6">
                            {{ $exp['description'] }}
                        </p>
                        
                        <ul class="space-y-3">
                            @foreach ($exp['tasks'] as $task)
                            <li class="flex items-start gap-3 text-sm text-slate-500 dark:text-slate-400 group-hover:text-white/80 transition-colors">
                                <i class="fa-solid fa-circle-check mt-1 text-brand group-hover:text-white"></i>
                                <span>{{ $task }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="contact" class="py-32 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="glass p-12 md:p-20 rounded-[4rem] grid lg:grid-cols-2 gap-16 items-center shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-brand/5 rounded-full blur-3xl -z-10"></div>
                
                <div class="space-y-12 reveal">
                    <div>
                        <h2 class="text-6xl font-black tracking-tighter mb-6 leading-none">Ayo kolaborasi <span class="text-brand">!</span></h2>
                        <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium">Tertarik dengan WEB Saya? Silakan hubungi saya sekarang.</p>
                    </div>
                    
                    <div class="grid gap-6">
                        <div class="flex items-center gap-6 group">
                            <a href="mailto:farisalif26@gmail.com" class="flex items-center gap-6">
                                <div class="w-14 h-14 glass rounded-2xl flex items-center justify-center text-brand text-xl group-hover:bg-brand group-hover:text-white transition shadow-sm">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <p class="text-lg font-bold hover:text-brand transition">farisalif26@gmail.com</p>
                            </a>
                        </div>
                        
                        <div class="flex items-center gap-6 group">
                            <a href="https://wa.me/6289682413126" target="_blank" class="flex items-center gap-6">
                                <div class="w-14 h-14 glass rounded-2xl flex items-center justify-center text-green-500 text-xl group-hover:bg-green-500 group-hover:text-white transition shadow-sm">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <p class="text-lg font-bold hover:text-green-500 transition">+62 896-8241-3126</p>
                            </a>
                        </div>

                        <div class="flex items-center gap-6 group">
                            <a href="{{ route('admin') }}" class="w-14 h-14 glass rounded-2xl flex items-center justify-center text-blue-500 text-xl group-hover:bg-blue-500 group-hover:text-white transition shadow-sm">
                                <i class="fas fa-cog"></i>
                            </a>
                            <a href="{{ route('admin') }}" class="text-lg font-bold hover:text-brand transition">Admin Panel</a>
                        </div>
                    </div>
                </div>

                <div class="reveal">
                    <form action="{{ route('store.message') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-4">
                            <input type="text" name="name" placeholder="Nama" class="w-full px-6 py-5 rounded-[1.5rem] bg-white dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 focus:ring-2 ring-brand transition outline-none shadow-sm" required>
                            <input type="email" name="email" placeholder="Email" class="w-full px-6 py-5 rounded-[1.5rem] bg-white dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 focus:ring-2 ring-brand transition outline-none shadow-sm" required>
                        </div>
                        <input type="text" name="subject" placeholder="Subjek" class="w-full px-6 py-5 rounded-[1.5rem] bg-white dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 focus:ring-2 ring-brand transition outline-none shadow-sm" required>
                        <textarea rows="4" name="message" placeholder="Pesan Anda" class="w-full px-6 py-5 rounded-[1.5rem] bg-white dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 focus:ring-2 ring-brand transition outline-none shadow-sm" required></textarea>
                        <button type="submit" class="w-full py-5 bg-brand text-white rounded-[1.5rem] font-black uppercase tracking-[0.2em] hover:scale-[1.02] active:scale-95 transition-all shadow-xl shadow-brand/20">
                            Kirim Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-20 text-center border-t border-slate-100 dark:border-slate-900">
        <div class="max-w-7xl mx-auto px-6 flex flex-col items-center gap-10">
            <div class="flex space-x-4">
                <a href="https://instagram.com/frisalif_" target="_blank" class="w-12 h-12 glass rounded-2xl flex items-center justify-center hover:bg-pink-600 hover:text-white transition-all hover:-translate-y-1">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://github.com/mfris26" target="_blank" class="w-12 h-12 glass rounded-2xl flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all hover:-translate-y-1">
                    <i class="fa-brands fa-github"></i>
                </a>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.5em]">&copy; 2026 {{ $profileData['name'] }} — Crafted with Passion</p>
        </div>
    </footer>

    <script>
        const reveal = () => {
            const reveals = document.querySelectorAll('.reveal');
            reveals.forEach(el => {
                const windowHeight = window.innerHeight;
                const elementTop = el.getBoundingClientRect().top;
                const elementVisible = 100;
                if (elementTop < windowHeight - elementVisible) {
                    el.classList.add('active');
                }
            });
        };
        window.addEventListener('scroll', reveal);
        window.addEventListener('load', reveal);
    </script>
</body>
</html>
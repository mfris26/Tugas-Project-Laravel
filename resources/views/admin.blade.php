<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Portfolio</title>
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

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .dark .glass {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-80 glass shadow-xl border-r border-slate-200 dark:border-slate-700">
            <div class="p-8">
                <h2 class="text-3xl font-bold bg-gradient-to-r from-brand to-purple-600 bg-clip-text text-transparent">Admin Panel</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">Kelola portfolio Anda</p>
            </div>
            <nav class="mt-6 px-6">
                <a href="{{ route('profil') }}" class="flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-brand hover:text-white rounded-2xl transition-all hover:translate-x-1 mb-2">
                    <i class="fas fa-arrow-left"></i>Kembali ke Profil
                </a>
                <a href="#profile" class="flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-brand hover:text-white rounded-2xl transition-all hover:translate-x-1 mb-2">
                    <i class="fas fa-user"></i>Profile
                </a>
                <a href="#messages" class="flex items-center gap-3 px-4 py-3 text-slate-700 dark:text-slate-300 hover:bg-brand hover:text-white rounded-2xl transition-all hover:translate-x-1">
                    <i class="fas fa-envelope"></i>Messages
                </a>
            </nav>
            <div class="absolute bottom-6 left-6">
                <button onclick="toggleTheme()" class="w-12 h-12 glass rounded-2xl flex items-center justify-center hover:bg-brand hover:text-white transition-all">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Messages Section -->
            <div id="messages" class="space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-3xl font-bold bg-gradient-to-r from-brand to-purple-600 bg-clip-text text-transparent">Messages</h3>
                    <span class="px-4 py-2 bg-brand text-white rounded-full text-sm font-semibold">{{ $messages->count() }} Pesan</span>
                </div>
                <div class="glass rounded-3xl p-8 shadow-xl">
                    @if ($messages->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full table-auto">
                                <thead>
                                    <tr class="border-b border-slate-200 dark:border-slate-700">
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700 dark:text-slate-300">Nama</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700 dark:text-slate-300">Email</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700 dark:text-slate-300">Subjek</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700 dark:text-slate-300">Pesan</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700 dark:text-slate-300">Tanggal</th>
                                        <th class="px-6 py-4 text-left font-semibold text-slate-700 dark:text-slate-300">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($messages as $message)
                                        <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                                            <td class="px-6 py-4">{{ $message->name }}</td>
                                            <td class="px-6 py-4">{{ $message->email }}</td>
                                            <td class="px-6 py-4">{{ $message->subject }}</td>
                                            <td class="px-6 py-4">{{ Str::limit($message->message, 50) }}</td>
                                            <td class="px-6 py-4">{{ $message->created_at->format('d M Y') }}</td>
                                            <td class="px-6 py-4">
                                                <form action="{{ route('admin.message.delete', $message->id) }}" method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-xl text-sm transition-all hover:scale-105">
                                                        <i class="fas fa-trash mr-1"></i>Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-16">
                            <i class="fas fa-inbox text-6xl text-slate-300 dark:text-slate-600 mb-4"></i>
                            <p class="text-xl text-slate-500 dark:text-slate-400">Belum ada pesan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>

</html>

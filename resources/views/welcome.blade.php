<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>E-Izin Sekolah | Smart School System</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
            .blob {
                position: absolute;
                width: 500px;
                height: 500px;
                background: linear-gradient(180deg, rgba(99, 102, 241, 0.2) 0%, rgba(168, 85, 247, 0.2) 100%);
                filter: blur(80px);
                border-radius: 50%;
                z-index: -1;
            }
        </style>
    </head>
    <body class="bg-slate-50 text-slate-900 overflow-x-hidden">
        
        <div class="blob -top-20 -left-20"></div>
        <div class="blob bottom-0 right-0" style="background: rgba(59, 130, 246, 0.15)"></div>

        <nav class="fixed w-full z-50 px-6 py-4">
            <div class="max-w-7xl mx-auto flex justify-between items-center glass border border-white/20 rounded-2xl px-6 py-3 shadow-sm">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-indigo-900">E-Izin<span class="text-indigo-500">Sekolah</span></span>
                </div>
                
                <div class="space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all active:scale-95">Daftar Akun</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <main class="relative min-h-screen flex items-center justify-center pt-20 pb-10 px-6">
            <div class="max-w-7xl mx-auto w-full grid lg:grid-cols-2 gap-16 items-center">
                
                <div class="space-y-8 text-center lg:text-left order-2 lg:order-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-bold uppercase tracking-wider">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        Sistem Perizinan Digital v3.0
                    </div>
                    
                    <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-900 leading-[1.1]">
                        Keluar Sekolah Jadi Lebih <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Mudah & Aman.</span>
                    </h1>
                    
                    <p class="text-lg text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Lupakan prosedur izin manual yang ribet. Ajukan izin dari smartphone, dapatkan QR Code, dan verifikasi instan di gerbang sekolah.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start mt-12">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all">
                            Mulai Sekarang
                        </a>
                        <div class="flex items-center gap-4 px-6 py-4 bg-white rounded-2xl border border-slate-200 shadow-sm">
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 border-2 border-white flex items-center justify-center text-[10px] font-bold">S</div>
                                <div class="w-8 h-8 rounded-full bg-purple-100 border-2 border-white flex items-center justify-center text-[10px] font-bold">M</div>
                                <div class="w-8 h-8 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center text-[10px] font-bold">K</div>
                            </div>
                            <p class="text-[10px] text-slate-500 font-medium leading-tight">Digunakan oleh<br><span class="text-slate-900 font-bold">500+ Siswa/Hari</span></p>
                        </div>
                    </div>
                </div>

                <div class="relative flex justify-center order-1 lg:order-2">
                    <div class="relative z-10 glass border border-white p-3 rounded-[2.5rem] shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-700 max-w-md w-full">
                        <div class="bg-slate-900 rounded-[2rem] overflow-hidden aspect-video flex items-center justify-center p-8">
                            <div class="text-center space-y-6">
                                <div class="w-20 h-20 bg-white p-2 rounded-2xl mx-auto shadow-lg shadow-indigo-500/20 flex items-center justify-center">
                                    <svg class="w-full h-full text-slate-900" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-3 0h2v3h-2v-3zm3 3h3v2h-3v-2zm-3 3h2v2h-2v-2zm3 0h3v2h-3v-2z"/></svg>
                                </div>
                                <div class="flex justify-center gap-3">
                                    <span class="px-2 py-1 bg-indigo-500 text-[8px] font-bold text-white rounded-full">QR SCANNER</span>
                                    <span class="px-2 py-1 bg-emerald-500 text-[8px] font-bold text-white rounded-full">RFID TAP</span>
                                </div>
                                <p class="text-slate-400 text-xs font-mono animate-pulse">Verifying student ID...</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-purple-200 rounded-3xl -z-10 animate-bounce"></div>
                    <div class="absolute -top-4 -left-4 w-16 h-16 bg-indigo-100 rounded-full -z-10"></div>
                </div>

            </div>
        </main>

        <footer class="fixed bottom-0 w-full py-6 text-center text-slate-400 text-xs">
            <p>&copy; 2026 SMK Negeri Proyek. All rights reserved.</p>
        </footer>

    </body>
</html>
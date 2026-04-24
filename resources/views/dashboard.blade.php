<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PERMIT | Digital Control</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid #e2e8f0;
        }

        .set-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.04), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        .input-shadow:focus {
            outline: none !important;
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1) !important;
        }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <nav class="fixed top-0 left-0 w-full z-50 glass-header shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex flex-col">
                <span class="text-[11px] font-bold text-indigo-600 uppercase tracking-widest leading-none mb-1">System Live Date</span>
                <span class="font-extrabold text-slate-900 text-base uppercase" id="live-date">...</span>
            </div>

            <div class="flex items-center gap-3 bg-white border border-slate-200 p-1.5 pl-5 rounded-[2rem] hover:shadow-md transition-all duration-300">
                <div class="text-right border-r border-slate-200 pr-4">
                    <p class="text-[9px] font-black text-indigo-500 uppercase tracking-[0.2em] leading-none mb-1">Authenticated</p>
                    <p class="text-sm font-extrabold text-slate-800 leading-none tracking-tight">{{ Auth::user()->name }}</p>
                </div>

                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="button" onclick="confirmLogout()" class="w-11 h-11 flex items-center justify-center bg-slate-50 text-rose-500 rounded-[1.2rem] border border-slate-100 hover:bg-rose-500 hover:text-white hover:rotate-12 transition-all duration-300 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pt-32 pb-20">
        
        <header class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tighter">
                    {{ Auth::user()->role == 'admin' ? 'Monitoring Panel' : 'Izin Keluar' }}
                </h1>
                <p class="text-slate-500 text-lg font-medium mt-2 italic">Kelola perizinan dengan sistem digital real-time.</p>
            </div>
            
            <div class="bg-slate-900 px-8 py-4 rounded-[2rem] flex items-center gap-6 shadow-2xl shadow-indigo-200/50">
                <div class="text-right pr-6 border-r border-slate-700">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-1 italic">Server Clock</p>
                    <p class="text-3xl font-black text-white leading-none tracking-tight" id="digital-clock">00:00:00</p>
                </div>
                <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </header>

        @if(Auth::user()->role == 'admin')
            <div class="bg-white rounded-[2.5rem] border border-slate-200 overflow-hidden set-shadow">
                <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-lg flex items-center gap-3">
                        <span class="w-3 h-3 bg-indigo-600 rounded-full animate-pulse"></span>
                        Antrean Pengajuan Izin
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] bg-white">
                                <th class="px-8 py-6">Nama Siswa</th>
                                <th class="px-8 py-6 text-center">Sektor & Waktu</th>
                                <th class="px-8 py-6">Detail Alasan</th>
                                <th class="px-8 py-6 text-right text-indigo-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($izins as $izin)
                            <tr class="hover:bg-indigo-50/30 transition-all">
                                <td class="px-8 py-8">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center font-bold text-slate-600 border border-slate-200 text-lg shadow-sm">
                                            {{ substr($izin->user->name, 0, 1) }}
                                        </div>
                                        <span class="font-extrabold text-slate-900 text-lg tracking-tight">{{ $izin->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-8 text-center">
                                    <span class="text-indigo-600 font-bold text-[10px] bg-indigo-50 px-3 py-1 rounded-full uppercase mb-2 tracking-widest inline-block">{{ $izin->jenis_izin }}</span>
                                    <span class="text-base font-extrabold text-slate-700 tracking-tight block">{{ $izin->jam_keluar }} - {{ $izin->jam_kembali }}</span>
                                </td>
                                <td class="px-8 py-8">
                                    <div class="max-w-md bg-slate-50 border border-slate-200 p-5 rounded-2xl shadow-sm">
                                        <p class="text-base font-bold text-slate-700 italic leading-relaxed">"{{ $izin->alasan }}"</p>
                                    </div>
                                </td>
                                <td class="px-8 py-8 text-right">
                                    <div class="flex justify-end gap-3">
                                        <form action="{{ route('izin.approve', $izin->id) }}" method="POST">
                                            @csrf
                                            <button type="button" onclick="confirmAction(this, 'Izinkan siswa?')" class="bg-indigo-600 text-white px-8 py-3 rounded-2xl text-xs font-bold uppercase tracking-widest hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all">Terima</button>
                                        </form>
                                        <form action="{{ route('izin.reject', $izin->id) }}" method="POST">
                                            @csrf
                                            <button type="button" onclick="confirmAction(this, 'Tolak pengajuan?', 'warning')" class="bg-white border border-slate-200 text-slate-500 px-8 py-3 rounded-2xl text-xs font-bold uppercase hover:bg-rose-50 hover:text-rose-500 hover:border-rose-100 transition-all">Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="py-32 text-center text-slate-300 font-bold text-2xl italic uppercase tracking-tighter opacity-30">No Pending Request.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <div class="lg:col-span-5">
                    <div class="bg-white p-10 rounded-[3rem] border border-slate-200 sticky top-32 set-shadow">
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-8 flex items-center gap-3">
                            <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
                            Form Pengajuan
                        </h3>
                        
                        <form id="form-pengajuan" action="{{ route('izin.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <div>
                                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 block px-2">Kategori</label>
                                <select name="jenis_izin" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-5 text-base font-bold input-shadow transition-all">
                                    <option value="Keluar Sekolah">Keluar Sekolah</option>
                                    <option value="Keluar Kelas">Keluar Kelas</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 block px-2">Jam Keluar</label>
                                    <input type="time" name="jam_keluar" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-5 text-base font-bold input-shadow transition-all" required>
                                </div>
                                <div>
                                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 block px-2">Jam Balik</label>
                                    <input type="time" name="jam_kembali" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-5 text-base font-bold input-shadow transition-all" required>
                                </div>
                            </div>
                            <div>
                                <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 block px-2">Alasan Keperluan</label>
                                <textarea name="alasan" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-6 text-base font-bold placeholder:text-slate-300 leading-relaxed input-shadow transition-all" placeholder="Tuliskan alasan lengkap Anda..." required></textarea>
                            </div>
                            
                            <button id="btn-submit" type="submit" class="w-full bg-indigo-600 text-white font-bold py-6 rounded-[2rem] shadow-2xl shadow-indigo-200 text-sm uppercase tracking-widest mt-4 hover:bg-indigo-700 hover:-translate-y-1 transition-all active:scale-95 italic">
                                Kirim Pengajuan →
                            </button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <h3 class="text-2xl font-extrabold text-slate-900 mb-8 flex justify-between items-center px-4 uppercase tracking-tighter italic">
                        Logs History
                        <span class="text-[11px] font-bold text-indigo-500 bg-indigo-50 px-4 py-1.5 rounded-full tracking-widest not-italic">{{ $riwayat->count() }} Records</span>
                    </h3>
                    <div class="space-y-6">
                        @forelse($riwayat as $r)
                        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-8 hover:border-indigo-400 transition-all set-shadow group">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 rounded-3xl flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform 
                                    {{ $r->status == 'disetujui' ? 'bg-emerald-50 text-emerald-500' : ($r->status == 'pending' ? 'bg-indigo-50 text-indigo-500' : 'bg-rose-50 text-rose-500') }}">
                                    @if($r->status == 'disetujui') 
                                        <svg class="w-8 h-8 font-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </div>
                                <div>
                                    <div class="flex items-center gap-4 mb-2">
                                        <p class="font-extrabold text-slate-900 text-lg tracking-tight uppercase italic">{{ $r->jenis_izin }}</p>
                                        <span class="text-[10px] font-bold px-3 py-1 bg-slate-100 text-slate-400 rounded-full tracking-tighter uppercase">{{ $r->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-base font-bold text-slate-600 italic mb-3 leading-relaxed">"{{ $r->alasan }}"</p>
                                    <p class="text-xs font-black text-indigo-500 uppercase tracking-[0.2em] font-mono">{{ $r->jam_keluar }} — {{ $r->jam_kembali }}</p>
                                </div>
                            </div>
                            
                            <div class="text-right flex flex-col items-end">
                                <p class="text-[10px] font-black uppercase mb-4 tracking-[0.3em] {{ $r->status == 'disetujui' ? 'text-emerald-500' : ($r->status == 'pending' ? 'text-indigo-500' : 'text-rose-500') }}">
                                    • {{ $r->status }}
                                </p>
                                
                                @if($r->status == 'disetujui')
                                    <a href="{{ route('izin.print', $r->id) }}" class="bg-slate-900 text-white px-8 py-3 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-indigo-600 hover:-translate-y-1 transition-all shadow-xl shadow-slate-200">Get Access QR</a>
                                @endif

                                @if($r->status == 'pending')
                                    <form action="{{ route('izin.cancel', $r->id) }}" method="POST">
                                        @csrf
                                        <button type="button" onclick="confirmAction(this, 'Batalkan pengajuan ini?', 'warning')" class="bg-white border-2 border-slate-200 text-rose-500 px-6 py-2.5 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="py-32 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-200 opacity-30 set-shadow">
                            <p class="text-slate-400 text-xl font-black italic uppercase tracking-widest leading-none">No_Logs_Found</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </main>

    <script>
        function updateLiveContent() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('live-date').innerText = now.toLocaleDateString('id-ID', options);
            document.getElementById('digital-clock').innerText = now.toLocaleTimeString('id-ID', { hour12: false });
        }
        setInterval(updateLiveContent, 1000);
        updateLiveContent();

        function confirmAction(button, message, type = 'question') {
            Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: type,
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Lanjutkan',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-[2rem] p-12 shadow-2xl' }
            }).then((result) => {
                if (result.isConfirmed) { button.closest('form').submit(); }
            });
        }

        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: "Sesi kerja Anda akan berakhir.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Logout Sekarang',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-[2rem] p-12 shadow-2xl' }
            }).then((result) => {
                if (result.isConfirmed) { document.getElementById('logout-form').submit(); }
            });
        }

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 2500, showConfirmButton: false, customClass: { popup: 'rounded-3xl shadow-2xl' } });
        @endif
        
        // --- 3. TAMBAHKAN SCRIPT ERROR DARI CONTROLLER ---
        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Ditolak!', text: "{{ session('error') }}", timer: 3500, showConfirmButton: false, customClass: { popup: 'rounded-3xl shadow-2xl' } });
        @endif

        // --- 4. SCRIPT ANTI DOUBLE-CLICK ---
        document.getElementById('form-pengajuan')?.addEventListener('submit', function() {
            let btn = document.getElementById('btn-submit');
            btn.disabled = true;
            btn.innerHTML = 'MENGIRIM... ⏳';
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        });
    </script>
</body>
</html>
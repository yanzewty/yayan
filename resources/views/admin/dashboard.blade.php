<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN PANEL | Konfirmasi Izin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .set-shadow { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.04), 0 10px 10px -5px rgba(0, 0, 0, 0.02); }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <nav class="fixed top-0 left-0 w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="font-black text-xl tracking-tighter uppercase">Admin<span class="text-indigo-600">Control</span></h1>
            </div>
            
            <form id="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="button" onclick="confirmLogout()" class="px-5 py-2.5 bg-rose-50 text-rose-600 rounded-xl font-bold text-xs hover:bg-rose-600 hover:text-white transition-all">
                    LOGOUT
                </button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pt-32 pb-20">
        
        <div class="mb-10 flex items-center justify-between">
            <div>
                <h2 class="text-4xl font-black text-slate-900 tracking-tighter italic flex items-center gap-3">
                    <span class="w-3 h-3 bg-rose-500 rounded-full animate-ping"></span> ANTREAN PERIZINAN
                </h2>
                <p class="text-slate-500 font-medium italic mt-2">Menunggu keputusan (Pending)</p>
            </div>
            <span class="bg-indigo-100 text-indigo-600 px-4 py-2 rounded-xl font-bold text-sm">{{ $pendingIzins->count() }} Permintaan</span>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-200 overflow-hidden set-shadow mb-20">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em] bg-slate-50/50 border-b border-slate-100">
                        <th class="px-10 py-6">Data Siswa</th>
                        <th class="px-10 py-6">Tanggal & Waktu</th>
                        <th class="px-10 py-6">Alasan Keluar</th>
                        <th class="px-10 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pendingIzins as $izin)
                    <tr class="hover:bg-slate-50 transition-all">
                        <td class="px-10 py-8">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white font-bold text-lg shadow-md">
                                    {{ substr($izin->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-black text-slate-900 text-lg leading-none mb-1">{{ $izin->user->name }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Siswa</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-10 py-8">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-bold text-slate-500 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $izin->created_at->format('d M Y') }}
                                </span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 text-[9px] font-black rounded-full uppercase tracking-widest">{{ $izin->jenis_izin }}</span>
                                    <p class="text-base font-black text-slate-800 tracking-tighter">{{ $izin->jam_keluar }} - {{ $izin->jam_kembali }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-10 py-8">
                            <div class="max-w-xs bg-white border border-slate-200 p-4 rounded-2xl shadow-sm italic text-slate-600 font-bold text-sm">
                                "{{ $izin->alasan }}"
                            </div>
                        </td>
                        <td class="px-10 py-8">
                            <div class="flex justify-end gap-3">
                                <form action="{{ route('izin.approve', $izin->id) }}" method="POST">
                                    @csrf
                                    <button type="button" onclick="confirmAction(this, 'Berikan akses izin kepada siswa ini?')" 
                                            class="bg-emerald-500 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-emerald-600 shadow-md transition-all active:scale-95">
                                        SETUJUI
                                    </button>
                                </form>
                                <form action="{{ route('izin.reject', $izin->id) }}" method="POST">
                                    @csrf
                                    <button type="button" onclick="confirmAction(this, 'Tolak pengajuan izin ini?', 'warning')" 
                                            class="bg-white border-2 border-slate-200 text-slate-400 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-rose-50 hover:text-rose-500 hover:border-rose-100 transition-all active:scale-95">
                                        TOLAK
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-24 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 mb-4 text-slate-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <p class="text-slate-400 text-xl font-black italic uppercase tracking-widest opacity-60">Tidak Ada Antrean Baru</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


        <div class="mb-10">
            <h2 class="text-2xl font-black text-slate-900 tracking-tighter italic">RIWAYAT KEPUTUSAN</h2>
            <p class="text-slate-500 font-medium italic mt-1 text-sm">Daftar izin yang sudah Anda setujui atau tolak.</p>
        </div>

        <div class="bg-white rounded-[2rem] border border-slate-200 overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayatIzins as $riwayat)
                    <tr class="hover:bg-slate-50 transition-all">
                        <td class="px-8 py-5">
                            <p class="font-extrabold text-slate-800">{{ $riwayat->user->name }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">{{ $riwayat->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <p class="text-sm font-bold text-slate-600">{{ $riwayat->jenis_izin }}</p>
                            <p class="text-xs font-bold text-slate-400 font-mono">{{ $riwayat->jam_keluar }} - {{ $riwayat->jam_kembali }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <p class="text-xs font-medium text-slate-500 italic truncate max-w-xs">"{{ $riwayat->alasan }}"</p>
                        </td>
                        <td class="px-8 py-5 text-right">
                            @if($riwayat->status == 'disetujui')
                                <span class="px-4 py-2 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-xl text-[10px] font-black uppercase tracking-widest">Disetujui</span>
                            @else
                                <span class="px-4 py-2 bg-rose-50 text-rose-600 border border-rose-100 rounded-xl text-[10px] font-black uppercase tracking-widest">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-16 text-center text-slate-400 text-sm font-bold italic">Belum ada riwayat keputusan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

    <script>
        // Fungsi Pop-up Tombol
        function confirmAction(button, message, type = 'question') {
            Swal.fire({
                title: 'Konfirmasi Admin', text: message, icon: type,
                showCancelButton: true, confirmButtonColor: '#4f46e5', cancelButtonColor: '#94a3b8',
                confirmButtonText: 'YA, LANJUTKAN', cancelButtonText: 'BATAL',
                customClass: { popup: 'rounded-[2rem] p-8 shadow-2xl' }
            }).then((result) => {
                if (result.isConfirmed) { button.closest('form').submit(); }
            });
        }

        function confirmLogout() {
            Swal.fire({
                title: 'Logout?', text: "Anda akan keluar dari sesi administrator.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#e11d48',
                confirmButtonText: 'LOGOUT SEKARANG',
                customClass: { popup: 'rounded-[2rem] p-8 shadow-2xl' }
            }).then((result) => {
                if (result.isConfirmed) { document.getElementById('logout-form').submit(); }
            });
        }

        // Menangkap Notifikasi
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{!! session('success') !!}", timer: 2500, showConfirmButton: false, customClass: { popup: 'rounded-[2rem]' } });
        @endif
        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Ditolak!', text: "{!! session('error') !!}", timer: 2500, showConfirmButton: false, customClass: { popup: 'rounded-[2rem]' } });
        @endif
    </script>
</body>
</html>
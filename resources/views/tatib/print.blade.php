<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Permit Pass | {{ $izin->user->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f1f5f9; 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact;
        }
        
        .ticket-cutout-top { clip-path: circle(50% at 50% 0); }
        .ticket-cutout-bottom { clip-path: circle(50% at 50% 100%); }

        /* SETTINGAN KHUSUS SAAT PRINT (PDF) */
        @media print {
            @page { 
                size: A4 landscape; /* Paksa kertas jadi mode landscape (tidur) */
                margin: 1cm; /* Kasih margin agar tidak kena tepi kertas */
            } 
            body { 
                background-color: white; 
                display: block; /* Hapus flexbox di body agar tidak error */
                padding: 0;
            }
            .no-print { display: none !important; }
            .print-shadow { box-shadow: none !important; border: 2px solid #cbd5e1; }
            .bg-cutout { background-color: white !important; }
            
            /* KUNCI UTAMA: Paksa agar tiket SELALU menyamping (horizontal) saat diprint */
            .cetak-area {
                display: flex !important;
                flex-direction: row !important;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .cetak-kiri { flex: 1 !important; padding: 2.5rem !important; }
            .cetak-garis { display: flex !important; }
            .cetak-kanan { width: 320px !important; padding: 2rem !important; }
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen p-8 bg-slate-100">

    <div class="max-w-4xl w-full flex justify-between items-center mb-8 no-print gap-4">
        <a href="{{ route('dashboard') }}" class="bg-white border-2 border-slate-300 text-slate-600 px-8 py-3 rounded-2xl font-bold text-sm uppercase tracking-widest hover:bg-slate-50 transition-all flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
        <button onclick="window.print()" class="bg-indigo-600 text-white px-10 py-3 rounded-2xl font-bold text-sm uppercase tracking-widest shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Dokumen
        </button>
    </div>

    <div class="cetak-area max-w-5xl w-full flex flex-col md:flex-row bg-white rounded-[2rem] shadow-2xl shadow-slate-300/50 print-shadow relative overflow-hidden">
        
        <div class="cetak-kiri flex-1 p-10 md:p-14 relative z-10">
            <div class="flex justify-between items-start mb-10 border-b-2 border-slate-100 pb-8">
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tighter uppercase leading-none">OFFICIAL <span class="text-indigo-600">E-PERMIT</span></h1>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.3em] mt-2">Sistem Perizinan Digital Terpadu</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Permit ID</p>
                    <p class="text-xl font-black text-indigo-600 tracking-widest font-mono">#PRMT-{{ str_pad($izin->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>

            <div class="flex items-center gap-6 mb-10">
                <div class="w-20 h-20 bg-slate-900 text-white rounded-[1.5rem] flex items-center justify-center text-4xl font-black shadow-lg">
                    {{ substr($izin->user->name, 0, 1) }}
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Nama Siswa / Pemohon</p>
                    <p class="text-3xl font-extrabold text-slate-900 leading-none tracking-tight">{{ $izin->user->name }}</p>
                    <div class="inline-block mt-3 bg-indigo-50 border border-indigo-100 text-indigo-600 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest">
                        Kategori: {{ $izin->jenis_izin }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-6 mb-8 bg-slate-50 p-6 rounded-3xl border border-slate-100">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Tanggal Keluar</p>
                    <p class="text-lg font-black text-slate-800">{{ $izin->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Waktu Izin (Out)</p>
                    <p class="text-lg font-black text-slate-800 font-mono">{{ $izin->jam_keluar }} WIB</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Waktu Balik (In)</p>
                    <p class="text-lg font-black text-indigo-600 font-mono">{{ $izin->jam_kembali }} WIB</p>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-2">Detail Keperluan</p>
                <p class="text-lg font-bold text-slate-600 italic leading-relaxed border-l-4 border-indigo-500 pl-4 bg-slate-50 py-3 pr-4 rounded-r-2xl">
                    "{{ $izin->alasan }}"
                </p>
            </div>
        </div>

        <div class="cetak-garis hidden md:flex flex-col justify-between items-center relative border-l-2 border-dashed border-slate-300 w-0">
            <div class="absolute -top-4 -left-4 w-8 h-8 bg-slate-100 rounded-full bg-cutout print-shadow"></div>
            <div class="absolute -bottom-4 -left-4 w-8 h-8 bg-slate-100 rounded-full bg-cutout print-shadow"></div>
        </div>

        <div class="cetak-kanan w-full md:w-80 bg-slate-900 p-10 flex flex-col items-center justify-center relative z-10 text-center">
            <div class="mb-8">
                <div class="bg-emerald-500 text-white text-xs font-black uppercase tracking-[0.4em] px-6 py-2 rounded-full mb-6 inline-block shadow-lg shadow-emerald-500/30">
                    APPROVED
                </div>
            </div>

            <div class="p-4 bg-white rounded-3xl mb-6 shadow-2xl relative group hover:scale-105 transition-transform">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=IZIN-{{ $izin->id }}-{{ urlencode($izin->user->name) }}" alt="QR Code" class="w-40 h-40 rounded-xl">
            </div>

            <p class="text-white font-bold text-sm tracking-widest mb-2 uppercase">{{ $izin->user->name }}</p>
            <p class="text-slate-400 text-[10px] uppercase tracking-[0.2em] leading-relaxed">
                Tunjukkan QR Code ini pada<br>Security / Petugas Piket
            </p>
        </div>

    </div>

</body>
</html>
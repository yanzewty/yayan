<?php

namespace App\Http\Controllers;

use App\Models\Izin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IzinController extends Controller
{
    /**
     * Menampilkan Dashboard (Admin vs Siswa)
     */
    public function index() 
    {
        $user = Auth::user();
        if ($user->role == 'admin') {
            // Data untuk Admin: Dipisah antara Antrean (Pending) dan Riwayat (Approve/Reject)
            $pendingIzins = Izin::where('status', 'pending')->with('user')->latest()->get();
            $riwayatIzins = Izin::whereIn('status', ['disetujui', 'ditolak'])->with('user')->latest()->get();
            return view('admin.dashboard', compact('pendingIzins', 'riwayatIzins'));
        } else {
            // Data untuk Siswa: Semua riwayat miliknya
            $riwayat = Izin::where('user_id', $user->id)->latest()->get();
            return view('dashboard', compact('riwayat'));
        }
    }

    /**
     * Proses Simpan Izin dengan Batas Kuota 3 Pending
     */
    public function store(Request $request)
    {
        // --- 1. FITUR ANTI-SPAM (Batas Maksimal 3 Pending) ---
        // Menghitung jumlah izin siswa yang masih berstatus 'pending'
        $jumlahPending = Izin::where('user_id', Auth::id())
                          ->where('status', 'pending')
                          ->count();

        // Jika sudah mencapai 3, blokir pengajuan baru
        if ($jumlahPending >= 3) {
            return back()->with('error', '⚠️ Batas maksimal! Kamu sudah memiliki 3 pengajuan yang sedang menunggu persetujuan Admin.');
        }

        // --- 2. Validasi Input ---
        $request->validate([
            'jenis_izin' => 'required',
            'jam_keluar' => 'required',
            'jam_kembali' => 'required',
            'alasan' => 'required|string|max:255',
        ]);

        // --- 3. Simpan ke Database ---
        Izin::create([
            'user_id' => Auth::id(),
            'jenis_izin' => $request->jenis_izin,
            'jam_keluar' => $request->jam_keluar,
            'jam_kembali' => $request->jam_kembali,
            'alasan' => $request->alasan,
            'status' => 'pending', 
        ]);

        return back()->with('success', '✅ Pengajuan izin kamu berhasil dikirim!');
    }

    /**
     * Siswa Membatalkan Pengajuan Sendiri
     */
    public function cancel($id)
    {
        $izin = Izin::findOrFail($id);

        // Keamanan: Hanya pemilik yang bisa hapus & hanya jika masih pending
        if ($izin->user_id !== Auth::id() || $izin->status !== 'pending') {
            abort(403, 'Akses Ditolak! Anda tidak bisa membatalkan izin ini.');
        }

        $izin->delete();

        return back()->with('success', '🗑️ Pengajuan izin berhasil dibatalkan.');
    }

    /**
     * Admin Menyetujui Izin
     */
    public function approve($id)
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Akses Ditolak!');
        
        $izin = Izin::findOrFail($id);
        $izin->update(['status' => 'disetujui']);
        
        return back()->with('success', '👍 Izin milik ' . $izin->user->name . ' telah DISETUJUI.');
    }

    /**
     * Admin Menolak Izin
     */
    public function reject($id)
    {
        if (Auth::user()->role !== 'admin') abort(403, 'Akses Ditolak!');
        
        $izin = Izin::findOrFail($id);
        $izin->update(['status' => 'ditolak']);
        
        return back()->with('error', '❌ Izin milik ' . $izin->user->name . ' telah DITOLAK.');
    }

    /**
     * Cetak QR Pass (Hanya jika disetujui)
     */
    public function print($id)
    {
        $izin = Izin::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        if($izin->status !== 'disetujui') {
            return redirect('/dashboard')->with('error', 'Izin belum disetujui, tidak bisa cetak QR.');
        }
        
        return view('tatib.print', compact('izin'));
    }
}
<div class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Form Pengajuan Izin</h2>
    <form action="/izin/simpan" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block font-medium">Pilih Jenis Izin</label>
            <select name="jenis_izin" class="w-full border-gray-300 rounded-lg">
                <option value="Keluar Sekolah">Keluar Sekolah</option>
                <option value="Keluar Kelas">Keluar Kelas</option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-medium">Dari Jam</label>
                <input type="time" name="jam_keluar" class="w-full border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block font-medium">Sampai Jam</label>
                <input type="time" name="jam_kembali" class="w-full border-gray-300 rounded-lg">
            </div>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Alasan</label>
            <textarea name="alasan" rows="3" class="w-full border-gray-300 rounded-lg" placeholder="Contoh: Sakit perut / Fotocopy buku"></textarea>
        </div>

        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-bold">Kirim Pengajuan</button>
    </form>
</div>
public function up()
{
    Schema::create('izins', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->enum('jenis_izin', ['Keluar Sekolah', 'Keluar Kelas']);
        $table->time('jam_keluar');
        $table->time('jam_kembali');
        $table->text('alasan');
        $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
        $table->string('qr_code')->nullable();
        $table->timestamps();
    });
}
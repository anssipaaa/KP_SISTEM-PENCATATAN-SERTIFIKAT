<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id(); // Primary key (id)
            
            // Foreign Key ke tabel users (relasi one-to-many)
            // Cascade on delete artinya: Jika akun user dihapus, sertifikatnya ikut terhapus otomatis
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            
            $table->string('nama_sertifikat');
            $table->string('jenis_kompetensi');
            $table->date('tanggal_terbit');
            $table->date('masa_berlaku')->nullable(); // nullable karena ada sertifikat yang berlaku seumur hidup
            $table->string('file_sertifikat'); // Menyimpan lokasi/nama file PDF/JPG-nya nanti
            
            // Status verifikasi dengan nilai awal 'menunggu'
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            
            $table->text('catatan_admin')->nullable(); // nullable karena admin belum tentu memberi catatan
            
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};

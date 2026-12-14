<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SertifikatController extends Controller
{
    /**
     * Menampilkan daftar sertifikat milik pengguna yang sedang login
     */
    public function index()
    {
        // Ambil data sertifikat HANYA milik user yang sedang login
        $sertifikats = Sertifikat::where('user_id', Auth::id())->latest()->get();

        // Kirim data tersebut ke halaman view
        return view('sertifikat.index', compact('sertifikats'));
    }

    /**
     * Menampilkan form tambah sertifikat
     */
    public function create()
    {
        return view('sertifikat.create');
    }

    /**
     * Memproses data form dan menyimpan file
     */
    public function store(Request $request)
    {
        // 1. Validasi Input dan File
        $request->validate([
            'nama_sertifikat' => 'required|string|max:255',
            'jenis_kompetensi' => 'required|string|max:255',
            'jenis_kompetensi_lainnya' => 'required_if:jenis_kompetensi,Lainnya|nullable|string|max:255',
            'nama_penyelenggara' => 'nullable|string|max:255',
            'tanggal_terbit' => 'required|date',
            'masa_berlaku' => 'nullable|date|after_or_equal:tanggal_terbit',
            // File wajib, harus berupa gambar (JPG, JPEG, PNG, WEBP), maksimal 1,5MB (1536 KB)
            'file_sertifikat' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:1536',
        ], [
            'jenis_kompetensi_lainnya.required_if' => 'Bidang kompetensi lainnya wajib diisi jika memilih opsi Lainnya!',
            'file_sertifikat.required' => 'File sertifikat wajib diunggah!',
            'file_sertifikat.file' => 'File sertifikat yang diunggah tidak valid!',
            'file_sertifikat.image' => 'Format file harus berupa JPG, JPEG, PNG, atau WEBP.',
            'file_sertifikat.mimes' => 'Format file harus berupa JPG, JPEG, PNG, atau WEBP.',
            'file_sertifikat.max' => 'Ukuran file sertifikat maksimal 1,5 MB.',
        ]);

        // 2. Menyimpan file ke dalam folder storage/app/public/sertifikats
        $filePath = $request->file('file_sertifikat')->store('sertifikats', 'public');

        // Format jenis kompetensi jika user memilih opsi Lainnya
        $jenisKompetensi = $request->jenis_kompetensi;
        if ($jenisKompetensi === 'Lainnya' && $request->filled('jenis_kompetensi_lainnya')) {
            $jenisKompetensi = 'Lainnya ('.trim($request->jenis_kompetensi_lainnya).')';
        }

        // 3. Menyimpan data ke database MySQL
        Sertifikat::create([
            'user_id' => Auth::id(),
            'nama_sertifikat' => $request->nama_sertifikat,
            'jenis_kompetensi' => $jenisKompetensi,
            'nama_penyelenggara' => $request->nama_penyelenggara,
            'tanggal_terbit' => $request->tanggal_terbit,
            'masa_berlaku' => $request->masa_berlaku,
            'file_sertifikat' => $filePath,
            'status_verifikasi' => 'menunggu', // otomatis menunggu persetujuan admin
        ]);

        // 4. Kembali ke halaman daftar dengan pesan sukses
        return redirect()->route('sertifikat.index')->with('success', 'Sertifikat berhasil diunggah dan sedang menunggu verifikasi.');
    }

    /**
     * Menampilkan detail dan file dokumen sertifikat
     */
    public function show(Sertifikat $sertifikat)
    {
        // ATURAN AMAN: Pastikan hanya pemiliknya yang boleh melihat!
        if ($sertifikat->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat sertifikat ini.');
        }

        return view('sertifikat.show', compact('sertifikat'));
    }

    /**
     * Menampilkan form edit sertifikat (hanya untuk status 'ditolak')
     */
    public function edit(Sertifikat $sertifikat)
    {
        // Pastikan hanya pemilik dan hanya ketika ditolak yang dapat mengedit
        if ($sertifikat->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengedit sertifikat ini.');
        }

        if ($sertifikat->status_verifikasi !== 'ditolak') {
            return redirect()->route('sertifikat.index')->with('error', 'Hanya sertifikat yang ditolak yang dapat diperbaiki.');
        }

        return view('sertifikat.edit', compact('sertifikat'));
    }

    /**
     * Memperbarui data sertifikat setelah perbaikan dan mengajukan ulang
     */
    public function update(Request $request, Sertifikat $sertifikat)
    {
        // Pastikan hanya pemilik dan hanya ketika ditolak yang dapat mengupdate
        if ($sertifikat->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak memperbarui sertifikat ini.');
        }

        if ($sertifikat->status_verifikasi !== 'ditolak') {
            return redirect()->route('sertifikat.index')->with('error', 'Hanya sertifikat yang ditolak yang dapat diperbaiki.');
        }

        // 1. Validasi Input dan File (file opsional saat pembaruan)
        $request->validate([
            'nama_sertifikat' => 'required|string|max:255',
            'jenis_kompetensi' => 'required|string|max:255',
            'jenis_kompetensi_lainnya' => 'required_if:jenis_kompetensi,Lainnya|nullable|string|max:255',
            'nama_penyelenggara' => 'nullable|string|max:255',
            'tanggal_terbit' => 'required|date',
            'masa_berlaku' => 'nullable|date|after_or_equal:tanggal_terbit',
            // File opsional saat pembaruan, jika diunggah harus gambar (JPG, JPEG, PNG, WEBP), maksimal 1,5MB (1536 KB)
            'file_sertifikat' => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:1536',
        ], [
            'jenis_kompetensi_lainnya.required_if' => 'Bidang kompetensi lainnya wajib diisi jika memilih opsi Lainnya!',
            'file_sertifikat.file' => 'File sertifikat yang diunggah tidak valid!',
            'file_sertifikat.image' => 'Format file harus berupa JPG, JPEG, PNG, atau WEBP.',
            'file_sertifikat.mimes' => 'Format file harus berupa JPG, JPEG, PNG, atau WEBP.',
            'file_sertifikat.max' => 'Ukuran file sertifikat maksimal 1,5 MB.',
        ]);

        // Format jenis kompetensi jika user memilih opsi Lainnya
        $jenisKompetensi = $request->jenis_kompetensi;
        if ($jenisKompetensi === 'Lainnya' && $request->filled('jenis_kompetensi_lainnya')) {
            $jenisKompetensi = 'Lainnya ('.trim($request->jenis_kompetensi_lainnya).')';
        }

        $updateData = [
            'nama_sertifikat' => $request->nama_sertifikat,
            'jenis_kompetensi' => $jenisKompetensi,
            'nama_penyelenggara' => $request->nama_penyelenggara,
            'tanggal_terbit' => $request->tanggal_terbit,
            'masa_berlaku' => $request->masa_berlaku,
            'status_verifikasi' => 'menunggu', // Status dikembalikan ke menunggu verifikasi
        ];

        // 2. Jika ada file baru yang diunggah, hapus file lama dan simpan file baru
        if ($request->hasFile('file_sertifikat')) {
            if ($sertifikat->file_sertifikat && Storage::disk('public')->exists($sertifikat->file_sertifikat)) {
                Storage::disk('public')->delete($sertifikat->file_sertifikat);
            }
            $updateData['file_sertifikat'] = $request->file('file_sertifikat')->store('sertifikats', 'public');
        }

        // Catatan admin tetap disimpan sebagai riwayat penolakan sebelumnya
        $sertifikat->update($updateData);

        return redirect()->route('sertifikat.index')->with('success', 'Sertifikat berhasil diperbarui dan diajukan ulang untuk verifikasi.');
    }

    /**
     * Menghapus sertifikat (Dilarang untuk role user, hanya Admin & Super Admin yang berhak)
     */
    public function destroy(Sertifikat $sertifikat)
    {
        abort(403, 'Penghapusan sertifikat hanya dapat dilakukan oleh Admin dan Super Admin.');
    }
}

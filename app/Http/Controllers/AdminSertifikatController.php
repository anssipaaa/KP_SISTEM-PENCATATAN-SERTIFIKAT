<?php

namespace App\Http\Controllers;

use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSertifikatController extends Controller
{
    /**
     * Menampilkan semua sertifikat dari seluruh mahasiswa untuk diverifikasi
     */
    public function index(Request $request)
    {
        // Query dasar: ambil semua sertifikat beserta data pemiliknya (user)
        $query = Sertifikat::with('user')->latest();

        // ATURAN FAKULTAS:
        // - super_admin: bisa lihat SEMUA fakultas
        // - admin biasa: hanya bisa lihat mahasiswa SEFAKULTAS (dengan pencocokan cerdas)
        if (auth()->user()->role === 'admin') {
            $adminFakultas = trim(auth()->user()->fakultas ?? '');
            $cleanFakultas = trim(preg_replace('/\b(fakultas|fak)\b/i', '', $adminFakultas));

            $query->whereHas('user', function ($q) use ($adminFakultas, $cleanFakultas) {
                $q->where(function ($sub) use ($adminFakultas, $cleanFakultas) {
                    $sub->where('fakultas', $adminFakultas)
                        ->orWhere('fakultas', 'like', "%{$adminFakultas}%");

                    if (!empty($cleanFakultas)) {
                        $sub->orWhere('fakultas', 'like', "%{$cleanFakultas}%");

                        // Cocokkan juga per kata kunci utama (misal: "Tarbiyah", "Keguruan")
                        $keywords = array_filter(
                            explode(' ', $cleanFakultas),
                            fn ($w) => strlen($w) > 3 && !in_array(strtolower($w), ['dan', 'ilmu', 'yang'])
                        );
                        foreach ($keywords as $kw) {
                            $sub->orWhere('fakultas', 'like', "%{$kw}%");
                        }
                    }
                });
            });
        }

        // Filter berdasarkan fakultas (hanya untuk super_admin)
        if ($request->filled('fakultas') && auth()->user()->role === 'super_admin') {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('fakultas', $request->fakultas);
            });
        }

        // Filter berdasarkan status jika admin memilih filter
        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->status);
        }

        $sertifikats = $query->get();

        // Ambil daftar fakultas untuk dropdown filter (hanya super_admin)
        $daftarFakultas = [];
        if (auth()->user()->role === 'super_admin') {
            $daftarFakultas = User::whereNotNull('fakultas')
                ->distinct()
                ->pluck('fakultas')
                ->toArray();
        }

        return view('admin.sertifikat.index', compact('sertifikats', 'daftarFakultas'));
    }

    /**
     * Memastikan Admin Fakultas hanya dapat mengakses data mahasiswa di fakultasnya
     */
    protected function authorizeFacultyAdmin(Sertifikat $sertifikat): void
    {
        if (auth()->user()->role === 'admin') {
            $adminFakultas = trim(auth()->user()->fakultas ?? '');
            $userFakultas = trim($sertifikat->user?->fakultas ?? '');

            $isMatch = false;
            if ($adminFakultas !== '' && $userFakultas !== '') {
                if (strcasecmp($adminFakultas, $userFakultas) === 0) {
                    $isMatch = true;
                } else {
                    $cleanAdmin = strtolower(trim(preg_replace('/\b(fakultas|fak)\b/i', '', $adminFakultas)));
                    $cleanUser = strtolower(trim(preg_replace('/\b(fakultas|fak)\b/i', '', $userFakultas)));

                    if ($cleanAdmin === $cleanUser || str_contains($cleanAdmin, $cleanUser) || str_contains($cleanUser, $cleanAdmin)) {
                        $isMatch = true;
                    } else {
                        // Cek kata kunci utama (misal: "tarbiyah", "keguruan")
                        $keywords = array_filter(
                            explode(' ', $cleanAdmin),
                            fn ($w) => strlen($w) > 3 && !in_array($w, ['dan', 'ilmu', 'yang'])
                        );
                        foreach ($keywords as $kw) {
                            if (str_contains($cleanUser, $kw)) {
                                $isMatch = true;
                                break;
                            }
                        }
                    }
                }
            }

            abort_if(
                ! $isMatch,
                403,
                'Anda hanya berhak mengakses dan memverifikasi sertifikat dari fakultas Anda sendiri.'
            );
        }
    }

    /**
     * Menampilkan detail sertifikat untuk direview admin
     */
    public function show(Sertifikat $sertifikat)
    {
        // Muat data pemilik sertifikat
        $sertifikat->load('user');
        $this->authorizeFacultyAdmin($sertifikat);

        return view('admin.sertifikat.show', compact('sertifikat'));
    }

    /**
     * Menyetujui sertifikat
     */
    public function approve(Sertifikat $sertifikat)
    {
        $sertifikat->load('user');
        $this->authorizeFacultyAdmin($sertifikat);

        $sertifikat->update([
            'status_verifikasi' => 'disetujui',
        ]);

        return redirect()->route('admin.sertifikat.index')
            ->with('success', "Sertifikat \"{$sertifikat->nama_sertifikat}\" berhasil DISETUJUI!");
    }

    /**
     * Menolak sertifikat (dengan catatan alasan)
     */
    public function reject(Request $request, Sertifikat $sertifikat)
    {
        $sertifikat->load('user');
        $this->authorizeFacultyAdmin($sertifikat);

        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi!',
        ]);

        $sertifikat->update([
            'status_verifikasi' => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.sertifikat.index')
            ->with('success', "Sertifikat \"{$sertifikat->nama_sertifikat}\" telah DITOLAK.");
    }

    /**
     * Menghapus sertifikat permanen (Admin Fakultas & Super Admin)
     */
    public function destroy(Sertifikat $sertifikat)
    {
        abort_if(! in_array(auth()->user()->role, ['admin', 'super_admin']), 403, 'Hanya Admin dan Super Admin yang berhak menghapus sertifikat.');

        // Jika Admin Fakultas biasa, pastikan sertifikat milik pengguna fakultasnya
        if (auth()->user()->role === 'admin' && $sertifikat->user && $sertifikat->user->fakultas !== auth()->user()->fakultas) {
            abort(403, 'Admin Fakultas hanya berhak menghapus sertifikat pada fakultasnya sendiri.');
        }

        // Hapus file fisik dari penyimpanan jika ada
        if ($sertifikat->file_sertifikat && Storage::disk('public')->exists($sertifikat->file_sertifikat)) {
            Storage::disk('public')->delete($sertifikat->file_sertifikat);
        }

        $nama = $sertifikat->nama_sertifikat;
        $sertifikat->delete();

        $roleLabel = auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin Fakultas';

        return redirect()->route('admin.sertifikat.index')
            ->with('success', "Sertifikat \"{$nama}\" berhasil dihapus permanen oleh {$roleLabel}.");
    }
}

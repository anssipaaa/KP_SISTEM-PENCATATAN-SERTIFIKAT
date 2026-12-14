<?php




use App\Http\Controllers\AdminSertifikatController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SertifikatController;


use App\Models\Sertifikat;
use App\Models\User;

// Halaman Awal (Depan)
Route::get('/', function () {
    $totalSertifikat = Sertifikat::count();
    $totalPengguna = User::whereIn('role', ['mahasiswa', 'dosen'])->count();
    $totalTerverifikasi = Sertifikat::where('status_verifikasi', 'disetujui')->count();

    return view('welcome', compact('totalSertifikat', 'totalPengguna', 'totalTerverifikasi'));
});

// Halaman Statistik Sertifikat Per Fakultas (Publik)
Route::get('/statistik-fakultas', function () {
    // Gunakan UPPER() untuk menggabungkan nama fakultas yang sama tapi beda huruf besar/kecil
    $daftarFakultas = User::whereNotNull('fakultas')
        ->where('fakultas', '!=', '')
        ->selectRaw('UPPER(TRIM(fakultas)) as fakultas_normalized, MIN(fakultas) as fakultas_original')
        ->groupByRaw('UPPER(TRIM(fakultas))')
        ->pluck('fakultas_original', 'fakultas_normalized');

    $fakultasStats = collect($daftarFakultas)->map(function (string $original, string $normalized): array {
        $query = Sertifikat::whereHas('user', fn ($q) => $q->whereRaw('UPPER(TRIM(fakultas)) = ?', [$normalized]));

        return [
            'nama' => mb_strtoupper($original),
            'total' => (clone $query)->count(),
            'disetujui' => (clone $query)->where('status_verifikasi', 'disetujui')->count(),
            'menunggu' => (clone $query)->where('status_verifikasi', 'menunggu')->count(),
            'ditolak' => (clone $query)->where('status_verifikasi', 'ditolak')->count(),
        ];
    })->sortByDesc('total')->values();

    $grandTotal = $fakultasStats->sum('total');
    $grandDisetujui = $fakultasStats->sum('disetujui');
    $grandMenunggu = $fakultasStats->sum('menunggu');
    $grandDitolak = $fakultasStats->sum('ditolak');

    return view('statistik-fakultas', compact(
        'fakultasStats',
        'grandTotal',
        'grandDisetujui',
        'grandMenunggu',
        'grandDitolak',
    ));
})->name('statistik.fakultas');

// Jalur khusus jika sudah login (auth)
Route::middleware(['auth', 'verified'])->group(function () {

    // JALUR SERTIFIKAT
    Route::get('/sertifikat', [SertifikatController::class, 'index'])->name('sertifikat.index');
    Route::get('/sertifikat/tambah', [SertifikatController::class, 'create'])->name('sertifikat.create');
    Route::post('/sertifikat', [SertifikatController::class, 'store'])->name('sertifikat.store');
    Route::get('/sertifikat/{sertifikat}/detail', [SertifikatController::class, 'show'])->name('sertifikat.show');
    // Tambahan: edit dan update untuk sertifikat yang ditolak
    Route::get('/sertifikat/{sertifikat}/edit', [SertifikatController::class, 'edit'])->name('sertifikat.edit');
    Route::put('/sertifikat/{sertifikat}', [SertifikatController::class, 'update'])->name('sertifikat.update');


    // PENGATUR LALU LINTAS DASHBOARD UTAMA
    Route::get('/dashboard', function () {
        if (in_array(auth()->user()->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $userId = auth()->id();
        $statistik = [
            'total' => Sertifikat::where('user_id', $userId)->count(),
            'menunggu' => Sertifikat::where('user_id', $userId)->where('status_verifikasi', 'menunggu')->count(),
            'disetujui' => Sertifikat::where('user_id', $userId)->where('status_verifikasi', 'disetujui')->count(),
            'ditolak' => Sertifikat::where('user_id', $userId)->where('status_verifikasi', 'ditolak')->count(),
        ];

        $sertifikatTerbaru = Sertifikat::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('statistik', 'sertifikatTerbaru'));
    })->name('dashboard');

    // JALUR KHUSUS ADMIN (Dilindungi Middleware 'role:admin,super_admin')
    Route::middleware(['role:admin,super_admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            $query = Sertifikat::query();

            // Jika admin biasa, filter berdasarkan fakultasnya (dengan pencocokan cerdas)
            if (auth()->user()->role === 'admin') {
                $adminFakultas = trim(auth()->user()->fakultas ?? '');
                $cleanFakultas = trim(preg_replace('/\b(fakultas|fak)\b/i', '', $adminFakultas));

                $query->whereHas('user', function ($q) use ($adminFakultas, $cleanFakultas) {
                    $q->where(function ($sub) use ($adminFakultas, $cleanFakultas) {
                        $sub->where('fakultas', $adminFakultas)
                            ->orWhere('fakultas', 'like', "%{$adminFakultas}%");

                        if (!empty($cleanFakultas)) {
                            $sub->orWhere('fakultas', 'like', "%{$cleanFakultas}%");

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

            $statistik = [
                'total' => (clone $query)->count(),
                'menunggu' => (clone $query)->where('status_verifikasi', 'menunggu')->count(),
                'disetujui' => (clone $query)->where('status_verifikasi', 'disetujui')->count(),
                'ditolak' => (clone $query)->where('status_verifikasi', 'ditolak')->count(),
            ];

            // 5 Sertifikat terbaru yang butuh verifikasi
            $perluVerifikasi = (clone $query)
                ->with('user')
                ->where('status_verifikasi', 'menunggu')
                ->latest()
                ->take(5)
                ->get();

            // Jika Super Admin, berikan ringkasan per fakultas
            $fakultasStats = [];
            if (auth()->user()->role === 'super_admin') {
                // Gunakan UPPER() untuk menggabungkan nama fakultas yang sama tapi beda huruf besar/kecil
                $daftarFakultas = User::whereNotNull('fakultas')
                    ->where('fakultas', '!=', '')
                    ->selectRaw('UPPER(TRIM(fakultas)) as fakultas_normalized, MIN(fakultas) as fakultas_original')
                    ->groupByRaw('UPPER(TRIM(fakultas))')
                    ->pluck('fakultas_original', 'fakultas_normalized');

                foreach ($daftarFakultas as $normalized => $original) {
                    $fakultasStats[] = [
                        'nama' => mb_strtoupper($original),
                        'total' => Sertifikat::whereHas('user', fn ($q) => $q->whereRaw('UPPER(TRIM(fakultas)) = ?', [$normalized]))->count(),
                        'menunggu' => Sertifikat::whereHas('user', fn ($q) => $q->whereRaw('UPPER(TRIM(fakultas)) = ?', [$normalized]))->where('status_verifikasi', 'menunggu')->count(),
                        'disetujui' => Sertifikat::whereHas('user', fn ($q) => $q->whereRaw('UPPER(TRIM(fakultas)) = ?', [$normalized]))->where('status_verifikasi', 'disetujui')->count(),
                    ];
                }
            }

            return view('admin.dashboard', compact('statistik', 'perluVerifikasi', 'fakultasStats'));
        })->name('admin.dashboard');

        // JALUR VERIFIKASI SERTIFIKAT OLEH ADMIN
        Route::get('/sertifikat', [AdminSertifikatController::class, 'index'])->name('admin.sertifikat.index');
        Route::get('/sertifikat/{sertifikat}', [AdminSertifikatController::class, 'show'])->name('admin.sertifikat.show');
        Route::patch('/sertifikat/{sertifikat}/approve', [AdminSertifikatController::class, 'approve'])->name('admin.sertifikat.approve');
        Route::patch('/sertifikat/{sertifikat}/reject', [AdminSertifikatController::class, 'reject'])->name('admin.sertifikat.reject');

        // HAK AKSES KHUSUS ADMIN & SUPER ADMIN (HAPUS SERTIFIKAT)
        Route::delete('/sertifikat/{sertifikat}', [AdminSertifikatController::class, 'destroy'])->name('admin.sertifikat.destroy');

        // MANAJEMEN PENGGUNA (KHUSUS SUPER ADMIN)
        Route::resource('users', AdminUserController::class)->names('admin.users');
    });

    // JALUR KHUSUS PROFILE (HANYA BISA DIAKSES ADMIN & SUPER ADMIN)
    Route::middleware(['role:admin,super_admin'])->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

require __DIR__.'/auth.php';

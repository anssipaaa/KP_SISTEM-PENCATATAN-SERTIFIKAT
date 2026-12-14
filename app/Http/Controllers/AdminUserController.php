<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Memastikan hanya Super Admin yang dapat mengakses controller ini
     */
    private function authorizeSuperAdmin(): void
    {
        abort_if(auth()->user()->role !== 'super_admin', 403, 'Akses ini hanya diperuntukkan bagi Super Administrator.');
    }

    /**
     * Menampilkan daftar semua pengguna sistem dengan filter dan pencarian
     */
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin();

        $query = User::query();

        // Pencarian Nama / Email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter Role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter Fakultas
        if ($request->filled('fakultas')) {
            $query->where('fakultas', $request->fakultas);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        // Statistik Pengguna
        $statistik = [
            'total' => User::count(),
            'mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'dosen' => User::where('role', 'dosen')->count(),
        ];

        // Daftar Fakultas unik untuk dropdown
        $daftarFakultas = User::whereNotNull('fakultas')
            ->where('fakultas', '!=', '')
            ->distinct()
            ->pluck('fakultas')
            ->toArray();

        return view('admin.users.index', compact('users', 'statistik', 'daftarFakultas'));
    }

    /**
     * Form tambah pengguna baru
     */
    public function create()
    {
        $this->authorizeSuperAdmin();

        return view('admin.users.create');
    }

    /**
     * Simpan pengguna baru ke database
     */
    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'nim_nip' => 'nullable|string|max:50|unique:users,nim_nip',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role' => 'required|in:super_admin,admin,mahasiswa,dosen',
            'fakultas' => 'nullable|string|max:255',
            'password' => 'required|string|min:6',
        ], [
            'nim_nip.unique' => 'NIM / NIP ini sudah terdaftar dalam sistem.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
        ]);

        User::create([
            'name' => $request->name,
            'nim_nip' => $request->nim_nip,
            'email' => $request->email,
            'role' => $request->role,
            'fakultas' => $request->role === 'super_admin' ? null : $request->fakultas,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Pengguna \"{$request->name}\" berhasil ditambahkan ke sistem.");
    }

    /**
     * Form edit data pengguna
     */
    public function edit(User $user)
    {
        $this->authorizeSuperAdmin();

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Perbarui data pengguna di database
     */
    public function update(Request $request, User $user)
    {
        $this->authorizeSuperAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'nim_nip' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'role' => 'required|in:super_admin,admin,mahasiswa,dosen',
            'fakultas' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',
        ], [
            'nim_nip.unique' => 'NIM / NIP ini sudah digunakan oleh akun lain.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
        ]);

        $data = [
            'name' => $request->name,
            'nim_nip' => $request->nim_nip,
            'email' => $request->email,
            'role' => $request->role,
            'fakultas' => $request->role === 'super_admin' ? null : $request->fakultas,
        ];

        // Jika password diisi, update password baru
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna \"{$user->name}\" berhasil diperbarui.");
    }

    /**
     * Hapus akun pengguna
     */
    public function destroy(User $user)
    {
        $this->authorizeSuperAdmin();

        // Mencegah super admin menghapus akunnya sendiri
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri saat sedang login!');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Akun \"{$nama}\" berhasil dihapus dari sistem.");
    }
}

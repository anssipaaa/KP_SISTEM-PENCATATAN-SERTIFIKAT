<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'captcha' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) {
                    $expected = session('login_captcha');
                    if ($expected === null || (int) $value !== (int) $expected) {
                        $fail('Jawaban perhitungan keamanan (captcha) salah.');
                    }
                },
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.required' => 'NIM atau Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Verifikasi keamanan (captcha) wajib diisi.',
            'captcha.numeric' => 'Jawaban captcha harus berupa angka.',
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $loginInput = trim($this->string('username'));
        $password = $this->string('password');

        $baseUrl = rtrim(env('BRIDGE_API_BASE_URL', 'https://bridge.uinssc.ac.id'), '/');

        // 1. Cek Cepat Akun Lokal (Admin / Super Admin / Email)
        // Jika login menggunakan format email atau akun lokal terdaftar sebagai admin/super_admin, prioritaskan login lokal instan
        $isEmailInput = filter_var($loginInput, FILTER_VALIDATE_EMAIL);
        $existingLocalUser = User::where('nim_nip', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if ($existingLocalUser && in_array($existingLocalUser->role, ['admin', 'super_admin'])) {
            if (Hash::check($password, $existingLocalUser->password)) {
                Auth::login($existingLocalUser, $this->boolean('remember'));
                RateLimiter::clear($this->throttleKey());
                return;
            }
        }

        $apiSuccess = false;
        $token = null;
        $bridgeUserData = [];

        // 2. Coba otentikasi via API Bridge UIN SSC / eCampuz (Timeout cepat 4 detik agar tidak menggantung)
        try {
            $response = Http::withoutVerifying()->timeout(4)->post($baseUrl . '/api/v2/portal/login', [
                'username' => $loginInput,
                'password' => $password,
            ]);

            if ($response->successful() && (int) $response->json('status') === 1) {
                $apiSuccess = true;
                $token = $response->json('data.token') ?? $response->json('token');
                $bridgeUserData = $response->json('data') ?? [];
            }
        } catch (\Throwable $e) {
            // Abaikan kegagalan koneksi agar bisa fallback ke akun lokal jika ada
        }

        // 3. Jika otentikasi API berhasil
        if ($apiSuccess && $token) {
            session(['bridge_api_token' => $token]);

            // Cari pengguna lokal berdasarkan NIM / NIP terlebih dahulu
            $user = User::where('nim_nip', $loginInput)->first();

            // Hanya tarik data /profil jika user baru atau profilnya belum lengkap (hemat waktu request)
            $profileData = [];
            if (! $user || empty($user->fakultas)) {
                try {
                    $profileRes = Http::withoutVerifying()->timeout(4)
                        ->withToken($token)
                        ->get($baseUrl . '/api/v2/profil');

                    if ($profileRes->successful() && (int) $profileRes->json('status') === 1) {
                        $profileData = $profileRes->json('data') ?? [];
                    }
                } catch (\Throwable $e) {
                    // Abaikan jika profil tidak dapat ditarik
                }
            }

            // Ekstrak nama
            $name = $profileData['nama'] ?? $bridgeUserData['nama'] ?? $bridgeUserData['name'] ?? $loginInput;

            // Ekstrak email (prioritas: email profil -> email kampus -> email login response -> default format)
            $email = !empty($profileData['email']) ? trim($profileData['email']) : null;
            if (empty($email) && !empty($profileData['email_kampus'])) {
                $email = trim($profileData['email_kampus']);
            }
            if (empty($email) && !empty($bridgeUserData['email'])) {
                $email = trim($bridgeUserData['email']);
            }

            // Role (default mahasiswa jika tidak ditentukan)
            $role = $bridgeUserData['role'] ?? 'mahasiswa';
            if (!in_array($role, ['mahasiswa', 'dosen', 'admin', 'super_admin'])) {
                $role = 'mahasiswa';
            }

            // Normalisasi jenis kelamin sesuai enum aplikasi (Laki-laki / Perempuan)
            $jk = $profileData['jenis_kelamin'] ?? null;
            if ($jk === 'L') {
                $jk = 'Laki-laki';
            } elseif ($jk === 'P') {
                $jk = 'Perempuan';
            }

            // Cari pengguna lokal berdasarkan NIM / NIP terlebih dahulu
            $user = User::where('nim_nip', $loginInput)->first();

            // Jika belum ditemukan dan email tersedia, cek apakah email sudah dipakai
            if (! $user && $email) {
                $user = User::where('email', $email)->first();
            }

            // Pastikan email tidak pernah null agar tidak melanggar integrity constraint database
            if (empty($email)) {
                $email = $user?->email ?? ($loginInput . '@student.uinssc.ac.id');
            }

            $userData = [
                'name' => $name,
                'email' => $email,
                'role' => $user?->role ?? $role,
                'nim_nip' => $loginInput,
                'fakultas' => $profileData['fakultas_nama'] ?? $user?->fakultas,
                'program_studi' => $profileData['program_studi_nama'] ?? $user?->program_studi,
                'no_hp' => $profileData['no_hp'] ?? $user?->no_hp,
                'tempat_lahir' => $profileData['tempat_lahir'] ?? $user?->tempat_lahir,
                'tanggal_lahir' => $profileData['tanggal_lahir'] ?? $user?->tanggal_lahir,
                'jenis_kelamin' => $jk ?? $user?->jenis_kelamin,
                'alamat' => $profileData['alamat'] ?? $user?->alamat,
            ];

            if (! $user) {
                $userData['password'] = Hash::make(Str::random(32));
                $user = User::create($userData);
            } else {
                $user->update($userData);
            }

            Auth::login($user, $this->boolean('remember'));
            RateLimiter::clear($this->throttleKey());
            return;
        }

        // 3. Fallback: Autentikasi lokal untuk akun Super Admin, Admin, atau akun lokal lainnya
        $localUser = User::where('nim_nip', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if ($localUser && Hash::check($password, $localUser->password)) {
            Auth::login($localUser, $this->boolean('remember'));
            RateLimiter::clear($this->throttleKey());
            return;
        }

        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => 'NIM / Username atau kata sandi yang Anda masukkan salah.',
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('username')).'|'.$this->ip());
    }
}

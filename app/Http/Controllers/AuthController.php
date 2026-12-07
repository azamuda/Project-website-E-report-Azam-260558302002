<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Laporan;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $identifier = trim($validated['identifier']);

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [mb_strtolower($identifier)])
            ->orWhere('nik', $identifier)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email/NIK atau kata sandi tidak sesuai.',
                'errors' => [
                    'identifier' => ['Email/NIK atau kata sandi tidak sesuai.'],
                ],
            ], 422);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json($this->authPayload($user, 'Login berhasil! Selamat datang kembali.'));
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => trim($validated['nama']),
            'nik' => $validated['nik'],
            'email' => mb_strtolower(trim($validated['email'])),
            'no_whatsapp' => trim($validated['phone']),
            'password' => $validated['password'],
            'kelurahan' => trim($validated['kelurahan']),
            'rt_rw' => trim($validated['rt_rw']),
            'alamat' => trim($validated['rt_rw']).' Kelurahan '.trim($validated['kelurahan']),
            'role' => 'warga',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(
            $this->authPayload($user, 'Registrasi warga berhasil. Selamat datang!'),
            201
        );
    }

    public function demo(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['warga', 'admin'])],
        ]);

        $user = $validated['role'] === 'admin'
            ? User::query()->firstOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'Administrator',
                    'password' => Hash::make('Password123!'),
                    'no_whatsapp' => '081100000001',
                    'kelurahan' => 'Sukamaju',
                    'rt_rw' => 'ADM-001',
                    'alamat' => 'Kantor Pelayanan Terpadu E-Report',
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]
            )
            : User::query()->firstOrCreate(
                ['email' => 'budi@warga.id'],
                [
                    'name' => 'Budi Santoso',
                    'nik' => '3201982736450001',
                    'password' => Hash::make('Password123!'),
                    'no_whatsapp' => '0812-3456-7890',
                    'kelurahan' => 'Sukamaju',
                    'rt_rw' => 'RT 03 / RW 04',
                    'alamat' => 'RT 03 / RW 04 Kelurahan Sukamaju',
                    'role' => 'warga',
                    'email_verified_at' => now(),
                ]
            );

        Auth::login($user);
        $request->session()->regenerate();

        $label = $user->isAdmin() ? 'ADMIN' : 'WARGA';

        return response()->json($this->authPayload($user, "Berhasil masuk ke Mode {$label}."));
    }

    public function csrf(): JsonResponse
    {
        return response()->json([
            'csrfToken' => csrf_token(),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Sesi akun telah selesai.',
            'authenticated' => false,
            'csrfToken' => csrf_token(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function authPayload(User $user, string $message): array
    {
        return [
            'message' => $message,
            'authenticated' => true,
            'role' => $user->role,
            'user' => $user->toFrontendArray(),
            'reports' => Laporan::query()
                ->with('pelapor')
                ->latest('tanggal')
                ->latest('id')
                ->get()
                ->map(fn (Laporan $laporan): array => $laporan->toFrontendArray(
                    publicOnly: ! $user->isAdmin() && $laporan->pelapor_id !== $user->id
                ))
                ->values()
                ->all(),
            'officers' => Petugas::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Petugas $petugas): array => $petugas->toFrontendArray())
                ->values()
                ->all(),
            'csrfToken' => csrf_token(),
        ];
    }
}

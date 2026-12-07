<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Petugas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EreportPageController extends Controller
{
    public function home(Request $request): View
    {
        return $this->renderPage($request, 'landing', false, 'warga');
    }

    public function login(Request $request): View
    {
        return $this->renderPage($request, 'login', false, 'warga');
    }

    public function register(Request $request): View
    {
        return $this->renderPage($request, 'register', false, 'warga');
    }

    public function wargaDashboard(Request $request): View
    {
        return $this->renderPage($request, 'warga-dashboard', true, 'warga');
    }

    public function adminDashboard(Request $request): View
    {
        return $this->renderPage($request, 'admin-dashboard', true, 'admin');
    }

    private function renderPage(Request $request, string $initialPage, bool $initialLoggedIn, string $initialRole): View
    {
        $authUser = $request->user();
        $authenticated = $authUser !== null;

        if ($authenticated) {
            $role = $authUser->isAdmin() ? 'admin' : 'warga';
            $loggedIn = true;
            if ($authUser->isAdmin() && in_array($initialPage, ['login', 'register', 'warga-dashboard'], true)) {
                $initialPage = 'admin-dashboard';
            } elseif (! $authUser->isAdmin() && in_array($initialPage, ['login', 'register', 'admin-dashboard'], true)) {
                $initialPage = 'warga-dashboard';
            }
        } else {
            $role = $initialRole;
            $loggedIn = $initialLoggedIn;
        }

        $reports = Schema::hasTable('laporans')
            ? Laporan::query()
                ->with('pelapor')
                ->latest('tanggal')
                ->latest('id')
                ->get()
                ->map(function (Laporan $laporan) use ($authenticated, $authUser, $initialLoggedIn): array {
                    $publicOnly = $authenticated
                        ? (! $authUser->isAdmin() && $laporan->pelapor_id !== $authUser->id)
                        : ! $initialLoggedIn;

                    return $laporan->toFrontendArray(publicOnly: $publicOnly);
                })
                ->values()
                ->all()
            : [];

        $officers = Schema::hasTable('petugas')
            ? Petugas::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Petugas $petugas): array => $petugas->toFrontendArray())
                ->values()
                ->all()
            : [];

        $userPayload = $authUser?->toFrontendArray() ?? $this->previewUser($role);

        $bootstrapData = [
            'initialPage' => $initialPage,
            'initialLoggedIn' => $loggedIn,
            'initialRole' => $role,
            'authenticated' => $authenticated,
            'user' => $userPayload,
            'reports' => $reports,
            'officers' => $officers,
            'categories' => Laporan::CATEGORIES,
            'csrfToken' => csrf_token(),
            'routes' => [
                'home' => route('home', [], false),
                'login' => route('login', [], false),
                'register' => route('register', [], false),
                'wargaDashboard' => route('warga.dashboard', [], false),
                'adminDashboard' => route('admin.dashboard', [], false),
                'exportCsv' => route('laporans.export', [], false),
            ],
        ];

        return view('welcome', [
            'initialPage' => $initialPage,
            'initialLoggedIn' => $loggedIn,
            'initialRole' => $role,
            'bootstrapData' => $bootstrapData,
        ]);
    }

    /**
     * Fallback preview payload for unauthenticated initial page views.
     *
     * @return array{id: int|null, nama: string, nik: string, email: string, phone: string, kelurahan: string, rtRw: string, domisili: string, role: string, initial: string, avatar: string}
     */
    private function previewUser(string $role): array
    {
        if ($role === 'admin') {
            return [
                'id' => null,
                'nama' => 'Administrator',
                'nik' => '',
                'email' => 'admin@gmail.com',
                'phone' => '081100000001',
                'kelurahan' => 'Sukamaju',
                'rtRw' => 'ADM-001',
                'domisili' => 'Kantor Pelayanan Terpadu E-Report',
                'role' => 'admin',
                'initial' => 'AD',
                'avatar' => '',
            ];
        }

        return [
            'id' => null,
            'nama' => 'Budi Santoso',
            'nik' => '3201982736450001',
            'email' => 'budi@warga.id',
            'phone' => '0812-3456-7890',
            'kelurahan' => 'Sukamaju',
            'rtRw' => 'RT 03 / RW 04',
            'domisili' => 'RT 03 / RW 04 Kelurahan Sukamaju',
            'role' => 'warga',
            'initial' => 'BS',
            'avatar' => '',
        ];
    }
}

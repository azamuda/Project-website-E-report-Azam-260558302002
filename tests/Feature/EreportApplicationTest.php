<?php

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('renders the landing page with hero section, CTA buttons, and trust indicators', function (): void {
    $response = $this->get('/');

    $response->assertSuccessful()
        ->assertSee('Lapor Kendala')
        ->assertSee('Buat Pengaduan Sekarang')
        ->assertSee('Lihat Laporan Warga')
        ->assertSee('24/7')
        ->assertSee('1.500+')
        ->assertSee('100%');
});

it('renders named application entry routes successfully', function (string $routeName, string $expectedText): void {
    $response = $this->get(route($routeName));

    $response->assertSuccessful()
        ->assertSee($expectedText);
})->with([
    'login route' => ['login', 'Selamat Datang'],
    'register route' => ['register', 'Registrasi Warga Baru'],
    'warga dashboard route' => ['warga.dashboard', 'Riwayat Laporan Saya'],
    'admin dashboard route' => ['admin.dashboard', 'Welcome Administrator !'],
]);

it('resolves dashboard routes based on user role', function (): void {
    $admin = User::factory()->admin()->make();
    $warga = User::factory()->make();

    expect($admin->dashboardRoute())->toBe(route('admin.dashboard'))
        ->and($warga->dashboardRoute())->toBe(route('warga.dashboard'));
});

it('creates laporan records linked to a user with date casts', function (): void {
    $user = User::factory()->create();
    $laporan = Laporan::factory()->for($user, 'pelapor')->proses()->create();

    expect($laporan->pelapor->is($user))->toBeTrue()
        ->and($user->laporan)->toHaveCount(1)
        ->and($laporan->tanggal)->toBeInstanceOf(Carbon::class)
        ->and($laporan->status)->toBe('proses');
});

it('returns accurate status descriptions for each workflow state', function (string $status, string $expectedDescription): void {
    $laporan = Laporan::factory()->make(['status' => $status]);

    expect($laporan->statusDescription())->toBe($expectedDescription);
})->with([
    'pending status' => ['pending', 'pengaduan menunggu peninjauan admin'],
    'proses status' => ['proses', 'pengaduan sedang ditindaklanjuti'],
    'selesai status' => ['selesai', 'pengaduan telah selesai ditangani'],
]);

it('seeds default admin, warga users, and laporan records via database seeder', function (): void {
    $this->seed();

    expect(User::where('email', 'admin@gmail.com')->where('role', 'admin')->exists())->toBeTrue()
        ->and(User::where('role', 'warga')->count())->toBeGreaterThanOrEqual(20)
        ->and(Laporan::count())->toBe(20);
});

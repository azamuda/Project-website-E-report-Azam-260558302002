<?php

use App\Models\Laporan;
use App\Models\Petugas;
use App\Models\User;
use App\Support\ImageUploadHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('registers a new citizen with valid 16-digit NIK and logs them in', function (): void {
    $response = $this->postJson(route('auth.register'), [
        'nik' => '3201123456789012',
        'nama' => 'Rina Kartika',
        'email' => 'rina@warga.id',
        'phone' => '081298765432',
        'password' => 'SecretPass123!',
        'password_confirmation' => 'SecretPass123!',
        'kelurahan' => 'Sukamaju',
        'rt_rw' => 'RT 05 / RW 02',
    ]);

    $response->assertCreated()
        ->assertJsonPath('authenticated', true)
        ->assertJsonPath('role', 'warga')
        ->assertJsonPath('user.nama', 'Rina Kartika')
        ->assertJsonPath('user.nik', '3201123456789012');

    $this->assertAuthenticated();
    expect(User::where('email', 'rina@warga.id')->where('role', 'warga')->exists())->toBeTrue();
});

it('rejects invalid NIK length during citizen registration', function (): void {
    $response = $this->postJson(route('auth.register'), [
        'nik' => '12345',
        'nama' => 'Rina Kartika',
        'email' => 'rina@warga.id',
        'phone' => '081298765432',
        'password' => 'SecretPass123!',
        'password_confirmation' => 'SecretPass123!',
        'kelurahan' => 'Sukamaju',
        'rt_rw' => 'RT 05 / RW 02',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['nik']);
});

it('authenticates users by email or NIK and rejects invalid credentials', function (): void {
    $warga = User::factory()->create([
        'email' => 'warga.test@ereport.id',
        'nik' => '3201555566667777',
        'password' => Hash::make('Password123!'),
    ]);

    $this->postJson(route('auth.login'), [
        'identifier' => '3201555566667777',
        'password' => 'Password123!',
    ])->assertSuccessful()
        ->assertJsonPath('user.id', $warga->id);

    $this->postJson(route('auth.logout'))->assertSuccessful();

    $this->postJson(route('auth.login'), [
        'identifier' => 'warga.test@ereport.id',
        'password' => 'WrongPassword',
    ])->assertUnprocessable();
});

it('supports demo login for both warga and admin and logout', function (): void {
    $this->postJson(route('auth.demo'), ['role' => 'admin'])
        ->assertSuccessful()
        ->assertJsonPath('role', 'admin')
        ->assertJsonPath('authenticated', true);

    $this->postJson(route('auth.logout'))
        ->assertSuccessful()
        ->assertJsonPath('authenticated', false);

    $this->postJson(route('auth.demo'), ['role' => 'warga'])
        ->assertSuccessful()
        ->assertJsonPath('role', 'warga')
        ->assertJsonPath('authenticated', true);
});

it('allows authenticated citizen to create, edit, and delete their own pending report', function (): void {
    $warga = User::factory()->create(['name' => 'Ahmad Warga']);

    $createResponse = $this->actingAs($warga)->post(route('laporans.store'), [
        'judul' => 'Saluran Air Tersumbat di Gang Melati',
        'kategori' => 'Infrastruktur',
        'rt_rw' => 'RT 02 / RW 01',
        'lokasi' => 'Gang Melati No. 8',
        'deskripsi' => 'Saluran air penuh lumpur dan meluap ketika hujan turun deras.',
        'foto' => UploadedFile::fake()->image('bukti.jpg', 640, 480),
    ], ['Accept' => 'application/json']);

    $createResponse->assertCreated()
        ->assertJsonPath('report.judul', 'Saluran Air Tersumbat di Gang Melati')
        ->assertJsonPath('report.status', 'Pending');

    $dbId = $createResponse->json('report.dbId');
    $laporan = Laporan::findOrFail($dbId);
    expect($laporan->foto)->toStartWith('data:image/');

    $this->actingAs($warga)->post(route('laporans.update', $laporan), [
        'judul' => 'Saluran Air Tersumbat Parah di Gang Melati',
        'kategori' => 'Kebersihan',
        'rt_rw' => 'RT 02 / RW 01',
        'lokasi' => 'Gang Melati No. 8',
        'deskripsi' => 'Sudah meluap ke teras warga sejak pagi hari.',
    ], ['Accept' => 'application/json'])
        ->assertSuccessful()
        ->assertJsonPath('report.judul', 'Saluran Air Tersumbat Parah di Gang Melati')
        ->assertJsonPath('report.kategori', 'Kebersihan');

    $this->actingAs($warga)->deleteJson(route('laporans.destroy', $laporan))
        ->assertSuccessful();

    expect(Laporan::find($dbId))->toBeNull();
});

it('forbids citizens from editing or deleting processed reports or other users reports', function (): void {
    $owner = User::factory()->create();
    $otherWarga = User::factory()->create();

    $pendingReport = Laporan::factory()->for($owner, 'pelapor')->create(['status' => 'pending']);
    $prosesReport = Laporan::factory()->for($owner, 'pelapor')->proses()->create();

    $this->actingAs($otherWarga)->postJson(route('laporans.update', $pendingReport), [
        'judul' => 'Coba Ubah Laporan Orang Lain',
        'kategori' => 'Infrastruktur',
        'rt_rw' => 'RT 01 / RW 01',
        'lokasi' => 'Jl. Test',
        'deskripsi' => 'Deskripsi percobaan akses tidak sah.',
    ])->assertForbidden();

    $this->actingAs($otherWarga)->deleteJson(route('laporans.destroy', $pendingReport))
        ->assertForbidden();

    $this->actingAs($owner)->deleteJson(route('laporans.destroy', $prosesReport))
        ->assertForbidden();
});

it('allows admin to respond with status, ditolak, response text, and completion photo while blocking warga', function (): void {
    $admin = User::factory()->admin()->create();
    $warga = User::factory()->create();
    $laporan = Laporan::factory()->for($warga, 'pelapor')->create(['status' => 'pending']);

    $this->actingAs($warga)->postJson(route('laporans.respond', $laporan), [
        'status' => 'selesai',
        'tanggapan' => 'Tidak diizinkan',
    ])->assertForbidden();

    $this->actingAs($admin)->post(route('laporans.respond', $laporan), [
        'status' => 'selesai',
        'tanggapan' => 'Perbaikan telah selesai dikerjakan oleh tim lapangan.',
        'petugas_responder' => 'Rizky Pratama',
        'foto_selesai' => UploadedFile::fake()->image('selesai.png', 800, 600),
    ], ['Accept' => 'application/json'])
        ->assertSuccessful()
        ->assertJsonPath('report.status', 'Selesai')
        ->assertJsonPath('report.tanggapan', 'Perbaikan telah selesai dikerjakan oleh tim lapangan.');

    $laporan->refresh();
    expect($laporan->status)->toBe('selesai')
        ->and($laporan->foto_selesai)->toStartWith('data:image/')
        ->and(count($laporan->history ?? []))->toBeGreaterThanOrEqual(3);

    $this->actingAs($admin)->postJson(route('laporans.respond', $laporan), [
        'status' => 'ditolak',
        'tanggapan' => 'Laporan duplikat.',
    ])->assertSuccessful()
        ->assertJsonPath('report.status', 'Ditolak');
});

it('records comments with authenticated author and role and supports public ticket tracking', function (): void {
    $admin = User::factory()->admin()->create(['name' => 'Admin Wilayah']);
    $warga = User::factory()->create(['name' => 'Dewi Pelapor']);
    $laporan = Laporan::factory()->for($warga, 'pelapor')->create();

    $this->actingAs($warga)->postJson(route('laporans.comments', $laporan), [
        'message' => 'Mohon segera ditindaklanjuti ya pak.',
    ])->assertCreated()
        ->assertJsonPath('report.comments.0.author', 'Dewi Pelapor')
        ->assertJsonPath('report.comments.0.role', 'warga');

    $this->actingAs($admin)->postJson(route('laporans.comments', $laporan), [
        'message' => 'Tim sedang menuju lokasi sekarang.',
    ])->assertCreated()
        ->assertJsonPath('report.comments.1.author', 'Administrator')
        ->assertJsonPath('report.comments.1.role', 'admin');

    $this->getJson(route('laporans.track', ['kode' => strtolower((string) $laporan->kode)]))
        ->assertSuccessful()
        ->assertJsonPath('report.id', $laporan->kode)
        ->assertJsonPath('report.comments', []);

    $this->getJson(route('laporans.track', ['kode' => 'REP-9999-999']))
        ->assertNotFound();
});

it('manages petugas officers and prevents duplicate report assignment', function (): void {
    $admin = User::factory()->admin()->create();
    $warga = User::factory()->create();
    $laporan = Laporan::factory()->for($warga, 'pelapor')->create(['status' => 'pending']);

    $this->actingAs($warga)->postJson(route('petugas.store'), [
        'nama' => 'Petugas Baru',
        'bidang' => 'Infrastruktur',
        'status' => 'Aktif',
    ])->assertForbidden();

    $createOfficer = $this->actingAs($admin)->postJson(route('petugas.store'), [
        'nama' => 'Bambang Teknisi',
        'bidang' => 'Infrastruktur',
        'status' => 'Aktif',
    ])->assertCreated();

    $officerId = $createOfficer->json('officer.id');

    $this->actingAs($admin)->patchJson(route('petugas.toggle', $officerId))
        ->assertSuccessful()
        ->assertJsonPath('officer.status', 'Nonaktif');

    $this->actingAs($admin)->postJson(route('petugas.assign', $officerId), [
        'laporan_id' => $laporan->id,
    ])->assertSuccessful()
        ->assertJsonPath('report.status', 'Proses')
        ->assertJsonPath('report.petugasResponder', 'Bambang Teknisi');

    $this->actingAs($admin)->postJson(route('petugas.assign', $officerId), [
        'laporan_id' => $laporan->id,
    ])->assertUnprocessable();

    expect(Petugas::findOrFail($officerId)->tugas_aktif)->toBe(1);
});

it('updates user profile without breaking report ownership and validates current password', function (): void {
    $warga = User::factory()->create([
        'name' => 'Nama Awal',
        'password' => Hash::make('OldPassword123!'),
    ]);
    $laporan = Laporan::factory()->for($warga, 'pelapor')->create();

    $this->actingAs($warga)->post(route('profile.update'), [
        'nama' => 'Nama Baru Warga',
        'phone' => '081233334444',
        'domisili' => 'RT 09 / RW 03 Kelurahan Cempaka',
    ], ['Accept' => 'application/json'])
        ->assertSuccessful()
        ->assertJsonPath('user.nama', 'Nama Baru Warga')
        ->assertJsonPath('reports.0.pelaporId', $warga->id)
        ->assertJsonPath('reports.0.pelapor', 'Nama Baru Warga');

    expect($laporan->fresh()->pelapor->name)->toBe('Nama Baru Warga');

    $this->actingAs($warga)->putJson(route('profile.password'), [
        'current_password' => 'WrongOldPass',
        'new_password' => 'NewPassword123!',
        'new_password_confirmation' => 'NewPassword123!',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['current_password']);

    $this->actingAs($warga)->putJson(route('profile.password'), [
        'current_password' => 'OldPassword123!',
        'new_password' => 'NewPassword123!',
        'new_password_confirmation' => 'NewPassword123!',
    ])->assertSuccessful();

    expect(Hash::check('NewPassword123!', $warga->fresh()->password))->toBeTrue();
});

it('restricts csv export to admin users only', function (): void {
    $admin = User::factory()->admin()->create();
    $warga = User::factory()->create();
    Laporan::factory()->for($warga, 'pelapor')->create();

    $this->actingAs($warga)->get(route('laporans.export'))->assertForbidden();

    $response = $this->actingAs($admin)->get(route('laporans.export'));
    $response->assertSuccessful();
    expect($response->headers->get('content-type'))->toContain('text/csv');
});

it('generates https asset urls when served behind an https reverse proxy', function (): void {
    $response = $this->withHeaders([
        'X-Forwarded-Proto' => 'https',
        'X-Forwarded-Host' => 'e-report.zamore.my.id',
        'Host' => 'e-report.zamore.my.id',
    ])->get('/');

    $response->assertSuccessful()
        ->assertDontSee('http://e-report.zamore.my.id/build/', false);
});

it('preserves the /api prefix when vercel normalizes CGI server variables', function (): void {
    $server = [
        'SCRIPT_FILENAME' => base_path('public/index.php'),
        'SCRIPT_NAME' => '/index.php',
        'PHP_SELF' => '/index.php',
        'REQUEST_URI' => '/api/auth/login',
        'REQUEST_METHOD' => 'POST',
    ];

    $request = Request::create('/api/auth/login', 'POST', [], [], [], $server);

    expect($request->path())->toBe('api/auth/login')
        ->and($request->getPathInfo())->toBe('/api/auth/login');

    $entrypoint = file_get_contents(base_path('api/index.php'));
    expect($entrypoint)->toContain("\$_SERVER['SCRIPT_NAME'] = '/index.php';")
        ->and($entrypoint)->toContain("\$_SERVER['PHP_SELF'] = '/index.php';")
        ->and($entrypoint)->toContain("unset(\$_SERVER['ORIG_SCRIPT_NAME']);");
});

it('returns a fresh csrf token from /api/auth/csrf', function (): void {
    $this->getJson(route('auth.csrf'))
        ->assertSuccessful()
        ->assertJsonStructure(['csrfToken']);
});

it('rejects mixed-case duplicate email on citizen registration and petugas creation with 422', function (): void {
    User::factory()->create([
        'email' => 'budi@warga.id',
        'nik' => '3201982736450001',
    ]);

    $this->postJson(route('auth.register'), [
        'nik' => '3201982736459999',
        'nama' => 'Budi Duplikat',
        'email' => 'Budi@Warga.ID',
        'phone' => '081234567890',
        'password' => 'SecretPass123!',
        'password_confirmation' => 'SecretPass123!',
        'kelurahan' => 'Sukamaju',
        'rt_rw' => 'RT 03 / RW 04',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $admin = User::factory()->admin()->create();
    Petugas::factory()->create(['email' => 'rizky@ereport.id']);

    $this->actingAs($admin)->postJson(route('petugas.store'), [
        'nama' => 'Rizky Duplikat',
        'email' => 'RIZKY@EREPORT.ID',
        'bidang' => 'Infrastruktur',
        'status' => 'Aktif',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('enforces role-matched dashboard initialPage for authenticated users', function (): void {
    $warga = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($warga)->get(route('admin.dashboard'))
        ->assertSuccessful()
        ->assertViewHas('initialPage', 'warga-dashboard');

    $this->actingAs($admin)->get(route('warga.dashboard'))
        ->assertSuccessful()
        ->assertViewHas('initialPage', 'admin-dashboard');
});

it('hides private comments and pelaporId on public GET /api/laporans and forbids commenting on other citizens reports', function (): void {
    $owner = User::factory()->create(['name' => 'Pemilik Laporan']);
    $otherWarga = User::factory()->create(['name' => 'Warga Lain']);
    $laporan = Laporan::factory()->for($owner, 'pelapor')->create([
        'comments' => [
            ['id' => 1, 'author' => 'Pemilik Laporan', 'role' => 'warga', 'timestamp' => '01 Des 2026, 10:00 WIB', 'message' => 'Pesan internal pelapor'],
        ],
    ]);

    $this->getJson(route('laporans.index'))
        ->assertSuccessful()
        ->assertJsonPath('reports.0.pelaporId', null)
        ->assertJsonPath('reports.0.comments', []);

    $this->actingAs($otherWarga)->postJson(route('laporans.comments', $laporan), [
        'message' => 'Komentar tidak sah',
    ])->assertForbidden();
});

it('allows admin to reset petugas_responder to default and syncs officer active task count', function (): void {
    $admin = User::factory()->admin()->create();
    $warga = User::factory()->create();
    $petugas = Petugas::factory()->create(['nama' => 'Rizky Pratama', 'tugas_aktif' => 1]);
    $laporan = Laporan::factory()->for($warga, 'pelapor')->proses()->create([
        'petugas_responder' => 'Rizky Pratama',
    ]);

    $this->actingAs($admin)->postJson(route('laporans.respond', $laporan), [
        'status' => 'proses',
        'tanggapan' => 'Dialihkan ke posko pusat.',
        'petugas_responder' => '',
    ])->assertSuccessful()
        ->assertJsonPath('report.petugasResponder', 'Petugas Admin Wilayah');

    expect($petugas->fresh()->tugas_aktif)->toBe(0);
});

it('converts uploaded PNG image to JPEG data URI without PHP deprecation warnings', function (): void {
    $png = UploadedFile::fake()->image('bukti.png', 1600, 900);
    $dataUri = ImageUploadHelper::toDataUri($png, 800);

    expect($dataUri)->toStartWith('data:image/jpeg;base64,');
});

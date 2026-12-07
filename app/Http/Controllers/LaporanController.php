<?php

namespace App\Http\Controllers;

use App\Http\Requests\RespondLaporanRequest;
use App\Http\Requests\StoreLaporanRequest;
use App\Http\Requests\UpdateLaporanRequest;
use App\Models\Laporan;
use App\Models\Petugas;
use App\Support\ImageUploadHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Laporan::query()
            ->with('pelapor')
            ->latest('tanggal')
            ->latest('id');

        if ($request->filled('status') && $request->string('status')->lower()->toString() !== 'all') {
            $query->where('status', $request->string('status')->lower()->toString());
        }

        if ($request->filled('kategori') && $request->string('kategori')->toString() !== 'all') {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        if ($request->filled('q')) {
            $keyword = '%'.mb_strtolower(trim($request->string('q')->toString())).'%';
            $query->where(function ($sub) use ($keyword): void {
                $sub->whereRaw('LOWER(judul) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(lokasi) LIKE ?', [$keyword])
                    ->orWhereRaw('LOWER(kode) LIKE ?', [$keyword])
                    ->orWhereHas('pelapor', fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', [$keyword]));
            });
        }

        $user = $request->user();

        $reports = $query->get()
            ->map(fn (Laporan $laporan): array => $laporan->toFrontendArray(
                publicOnly: $user === null || (! $user->isAdmin() && $laporan->pelapor_id !== $user->id)
            ))
            ->values()
            ->all();

        return response()->json(['reports' => $reports]);
    }

    public function track(string $kode): JsonResponse
    {
        $normalized = mb_strtolower(trim($kode));

        $laporan = Laporan::query()
            ->with('pelapor')
            ->whereRaw('LOWER(kode) = ?', [$normalized])
            ->first();

        if (! $laporan) {
            return response()->json([
                'message' => "Pengaduan dengan kode \"{$kode}\" tidak ditemukan.",
            ], 404);
        }

        return response()->json([
            'report' => $laporan->toFrontendArray(publicOnly: true),
        ]);
    }

    public function store(StoreLaporanRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $foto = $request->hasFile('foto')
            ? ImageUploadHelper::toDataUri($request->file('foto'))
            : 'https://images.unsplash.com/photo-1584467735815-f778f274e296?auto=format&fit=crop&w=800&q=80';

        $laporan = Laporan::query()->create([
            'pelapor_id' => $user->id,
            'judul' => trim($validated['judul']),
            'kategori' => $validated['kategori'],
            'rt_rw' => trim($validated['rt_rw']),
            'lokasi' => trim($validated['lokasi']),
            'deskripsi' => trim($validated['deskripsi']),
            'tanggal' => now()->toDateString(),
            'status' => 'pending',
            'foto' => $foto,
        ]);

        $laporan->load('pelapor');

        return response()->json([
            'message' => 'Pengaduan baru berhasil dikirimkan!',
            'report' => $laporan->toFrontendArray(),
        ], 201);
    }

    public function update(UpdateLaporanRequest $request, Laporan $laporan): JsonResponse
    {
        $validated = $request->validated();
        $history = $laporan->history ?? [];

        $foto = $laporan->foto;
        if ($request->boolean('remove_foto')) {
            $foto = null;
        }
        if ($request->hasFile('foto')) {
            $foto = ImageUploadHelper::toDataUri($request->file('foto'));
        }

        $isAdmin = $request->user()?->isAdmin() ?? false;

        $history[] = [
            'id' => $this->nextEntryId($history),
            'type' => 'status',
            'timestamp' => $this->wibTimestamp(),
            'title' => $isAdmin ? 'Pengaduan diperbarui administrator' : 'Pengaduan diperbarui warga',
            'description' => $isAdmin
                ? 'Administrator memperbarui rincian pengaduan.'
                : 'Pelapor memperbarui rincian pengaduan sebelum diverifikasi.',
        ];

        $laporan->update([
            'judul' => trim($validated['judul']),
            'kategori' => $validated['kategori'],
            'rt_rw' => trim($validated['rt_rw']),
            'lokasi' => trim($validated['lokasi']),
            'deskripsi' => trim($validated['deskripsi']),
            'foto' => $foto,
            'history' => $history,
        ]);

        $laporan->load('pelapor');

        return response()->json([
            'message' => 'Pengaduan berhasil diperbarui.',
            'report' => $laporan->toFrontendArray(),
        ]);
    }

    public function destroy(Request $request, Laporan $laporan): JsonResponse
    {
        Gate::authorize('delete', $laporan);

        $laporan->delete();
        Petugas::syncActiveTaskCounts();

        return response()->json([
            'message' => 'Pengaduan berhasil dihapus.',
            'officers' => Petugas::query()->orderBy('id')->get()->map(fn (Petugas $p): array => $p->toFrontendArray())->values()->all(),
        ]);
    }

    public function respond(RespondLaporanRequest $request, Laporan $laporan): JsonResponse
    {
        $validated = $request->validated();
        $history = $laporan->history ?? [];
        $newStatus = $validated['status'];
        $statusChanged = $laporan->status !== $newStatus;
        $tanggapan = array_key_exists('tanggapan', $validated) ? trim((string) $validated['tanggapan']) : (string) $laporan->tanggapan;
        $tanggapanChanged = $tanggapan !== '' && $tanggapan !== (string) $laporan->tanggapan;

        if (array_key_exists('petugas_responder', $validated)) {
            $responder = filled($validated['petugas_responder'])
                ? trim((string) $validated['petugas_responder'])
                : 'Petugas Admin Wilayah';
        } else {
            $responder = $laporan->petugas_responder ?: 'Petugas Admin Wilayah';
        }

        $responderChanged = $responder !== (string) ($laporan->petugas_responder ?? '');

        $fotoSelesai = $laporan->foto_selesai;
        if ($request->boolean('remove_foto_selesai')) {
            $fotoSelesai = null;
        }

        $photoUploaded = false;
        if ($request->hasFile('foto_selesai')) {
            $fotoSelesai = ImageUploadHelper::toDataUri($request->file('foto_selesai'));
            $photoUploaded = true;
        }

        if ($statusChanged) {
            $statusTitle = ucfirst($newStatus);
            $history[] = [
                'id' => $this->nextEntryId($history),
                'type' => 'status',
                'timestamp' => $this->wibTimestamp(),
                'title' => "Status: {$statusTitle}",
                'description' => "Status laporan diperbarui oleh {$responder}.",
            ];
        }

        if ($responderChanged && $responder !== 'Petugas Admin Wilayah') {
            $history[] = [
                'id' => $this->nextEntryId($history),
                'type' => 'status',
                'timestamp' => $this->wibTimestamp(),
                'title' => "Penugasan Petugas: {$responder}",
                'description' => "Laporan ditugaskan kepada {$responder}.",
            ];
        }

        if ($tanggapanChanged) {
            $history[] = [
                'id' => $this->nextEntryId($history),
                'type' => 'status',
                'timestamp' => $this->wibTimestamp(),
                'title' => 'Tanggapan Resmi Petugas',
                'description' => $tanggapan,
            ];
        }

        if ($photoUploaded) {
            $history[] = [
                'id' => $this->nextEntryId($history),
                'type' => 'status',
                'timestamp' => $this->wibTimestamp(),
                'title' => 'Bukti penanganan diunggah',
                'description' => 'Petugas melampirkan foto hasil penanganan.',
            ];
        }

        $laporan->update([
            'status' => $newStatus,
            'tanggapan' => $tanggapan !== '' ? $tanggapan : null,
            'petugas_responder' => $responder,
            'foto_selesai' => $fotoSelesai,
            'history' => $history,
        ]);

        Petugas::syncActiveTaskCounts();
        $laporan->load('pelapor');

        return response()->json([
            'message' => 'Perubahan dan respon petugas berhasil disimpan!',
            'report' => $laporan->toFrontendArray(),
            'officers' => Petugas::query()->orderBy('id')->get()->map(fn (Petugas $p): array => $p->toFrontendArray())->values()->all(),
        ]);
    }

    public function comment(Request $request, Laporan $laporan): JsonResponse
    {
        Gate::authorize('comment', $laporan);

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:500'],
        ]);

        $user = $request->user();
        $author = $user->isAdmin() ? 'Administrator' : $user->name;
        $message = trim($validated['message']);
        $timestamp = $this->wibTimestamp();

        $comments = $laporan->comments ?? [];
        $comments[] = [
            'id' => $this->nextEntryId($comments),
            'author' => $author,
            'role' => $user->role,
            'timestamp' => $timestamp,
            'message' => $message,
        ];

        $history = $laporan->history ?? [];
        $history[] = [
            'id' => $this->nextEntryId($history),
            'type' => 'comment',
            'timestamp' => $timestamp,
            'title' => $user->isAdmin() ? 'Catatan dari Administrator' : "Pembaruan dari {$author}",
            'description' => $message,
        ];

        $laporan->update([
            'comments' => $comments,
            'history' => $history,
        ]);

        $laporan->load('pelapor');

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan.',
            'report' => $laporan->toFrontendArray(),
        ], 201);
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Akses khusus administrator.');

        $filename = 'rekap-pengaduan-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Kode', 'Pelapor', 'Judul', 'Kategori', 'RT/RW', 'Lokasi', 'Tanggal', 'Status', 'Petugas', 'Tanggapan']);

            Laporan::query()
                ->with('pelapor')
                ->latest('tanggal')
                ->latest('id')
                ->get()
                ->each(function (Laporan $laporan) use ($handle): void {
                    $row = $laporan->toFrontendArray();
                    fputcsv($handle, [
                        $this->safeCsvCell($row['kode']),
                        $this->safeCsvCell($row['pelapor']),
                        $this->safeCsvCell($row['judul']),
                        $this->safeCsvCell($row['kategori']),
                        $this->safeCsvCell($row['rtRw']),
                        $this->safeCsvCell($row['lokasi']),
                        $this->safeCsvCell($row['tanggal']),
                        $this->safeCsvCell($row['status']),
                        $this->safeCsvCell($row['petugasResponder']),
                        $this->safeCsvCell($row['tanggapan']),
                    ]);
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function safeCsvCell(?string $value): string
    {
        $text = (string) ($value ?? '');

        if ($text !== '' && preg_match('/^[=+\-@\t\r]/', $text) === 1) {
            return "'".$text;
        }

        return $text;
    }

    /**
     * @param  array<int, array<string, mixed>>  $entries
     */
    private function nextEntryId(array $entries): int
    {
        $maxId = 0;

        foreach ($entries as $entry) {
            $maxId = max($maxId, (int) ($entry['id'] ?? 0));
        }

        return max((int) (microtime(true) * 1000), $maxId + 1);
    }

    private function wibTimestamp(): string
    {
        return now()->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB';
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePetugasRequest;
use App\Models\Laporan;
use App\Models\Petugas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PetugasController extends Controller
{
    public function store(StorePetugasRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $nama = trim($validated['nama']);
        $email = filled($validated['email'] ?? null)
            ? mb_strtolower(trim((string) $validated['email']))
            : $this->uniqueEmailForName($nama);

        $petugas = Petugas::query()->create([
            'nama' => $nama,
            'email' => $email,
            'bidang' => trim($validated['bidang']),
            'status' => $validated['status'],
            'tugas_aktif' => 0,
        ]);

        return response()->json([
            'message' => 'Petugas baru berhasil ditambahkan.',
            'officer' => $petugas->toFrontendArray(),
        ], 201);
    }

    public function toggle(Request $request, Petugas $petugas): JsonResponse
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Akses khusus administrator.');

        $petugas->update([
            'status' => $petugas->status === 'Aktif' ? 'Nonaktif' : 'Aktif',
        ]);

        return response()->json([
            'message' => "Status {$petugas->nama} diubah menjadi {$petugas->status}.",
            'officer' => $petugas->toFrontendArray(),
        ]);
    }

    public function assign(Request $request, Petugas $petugas): JsonResponse
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Akses khusus administrator.');

        $validated = $request->validate([
            'laporan_id' => ['required', 'integer', 'exists:laporans,id'],
        ]);

        $laporan = Laporan::query()->with('pelapor')->findOrFail($validated['laporan_id']);

        if (in_array($laporan->status, ['selesai', 'ditolak'], true)) {
            return response()->json([
                'message' => 'Laporan yang sudah selesai atau ditolak tidak dapat ditugaskan.',
            ], 422);
        }

        if ($laporan->petugas_responder === $petugas->nama) {
            return response()->json([
                'message' => "Laporan {$laporan->kode} sudah ditugaskan kepada {$petugas->nama}.",
            ], 422);
        }

        $history = $laporan->history ?? [];
        $newStatus = $laporan->status === 'pending' ? 'proses' : $laporan->status;
        $maxId = 0;

        foreach ($history as $entry) {
            $maxId = max($maxId, (int) ($entry['id'] ?? 0));
        }

        $history[] = [
            'id' => max((int) (microtime(true) * 1000), $maxId + 1),
            'type' => 'status',
            'timestamp' => now()->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB',
            'title' => "Penugasan Petugas: {$petugas->nama}",
            'description' => "Laporan ditugaskan kepada {$petugas->nama} (Bidang {$petugas->bidang}).",
        ];

        $laporan->update([
            'status' => $newStatus,
            'petugas_responder' => $petugas->nama,
            'history' => $history,
        ]);

        Petugas::syncActiveTaskCounts();
        $laporan->load('pelapor');

        return response()->json([
            'message' => "Laporan {$laporan->kode} ditugaskan kepada {$petugas->nama}.",
            'report' => $laporan->toFrontendArray(),
            'officers' => Petugas::query()->orderBy('id')->get()->map(fn (Petugas $p): array => $p->toFrontendArray())->values()->all(),
        ]);
    }

    private function uniqueEmailForName(string $nama): string
    {
        $slug = Str::slug($nama, '.');
        $slug = $slug !== '' ? $slug : 'petugas';
        $candidate = "{$slug}@ereport.id";
        $suffix = 1;

        while (Petugas::query()->where('email', $candidate)->exists()) {
            $suffix++;
            $candidate = "{$slug}.{$suffix}@ereport.id";
        }

        return $candidate;
    }
}

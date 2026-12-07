<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Laporan;
use App\Support\ImageUploadHelper;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $updates = [
            'name' => trim($validated['nama']),
            'no_whatsapp' => trim($validated['phone']),
            'alamat' => trim($validated['domisili']),
        ];

        if ($request->hasFile('avatar')) {
            $updates['foto'] = ImageUploadHelper::toDataUri($request->file('avatar'), 600);
        }

        $user->update($updates);
        $user->refresh();

        return response()->json([
            'message' => 'Data profil berhasil diperbarui.',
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
        ]);
    }

    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $user->update([
            'password' => $validated['new_password'],
        ]);

        return response()->json([
            'message' => 'Kata sandi berhasil diperbarui.',
        ]);
    }
}

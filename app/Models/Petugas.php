<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    use HasFactory;

    protected $table = 'petugas';

    protected $fillable = [
        'nama',
        'email',
        'bidang',
        'status',
        'tugas_aktif',
    ];

    protected $attributes = [
        'status' => 'Aktif',
        'tugas_aktif' => 0,
    ];

    protected function casts(): array
    {
        return [
            'tugas_aktif' => 'integer',
        ];
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->nama)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            if ($word !== '') {
                $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        return mb_substr($initials !== '' ? $initials : 'PT', 0, 2);
    }

    /**
     * Recalculate active task counts across all officers based on open reports.
     */
    public static function syncActiveTaskCounts(): void
    {
        $counts = Laporan::query()
            ->whereNotNull('petugas_responder')
            ->where('petugas_responder', '!=', '')
            ->whereNotIn('status', ['selesai', 'ditolak'])
            ->selectRaw('petugas_responder, COUNT(*) as aggregate')
            ->groupBy('petugas_responder')
            ->pluck('aggregate', 'petugas_responder');

        static::query()->get()->each(function (self $petugas) use ($counts): void {
            $activeCount = (int) ($counts[$petugas->nama] ?? 0);

            if ($petugas->tugas_aktif !== $activeCount) {
                $petugas->forceFill(['tugas_aktif' => $activeCount])->save();
            }
        });
    }

    /**
     * @return array{id: int, nama: string, initials: string, email: string, bidang: string, tugas: int, status: string}
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => (int) $this->id,
            'nama' => $this->nama,
            'initials' => $this->initials(),
            'email' => $this->email,
            'bidang' => $this->bidang,
            'tugas' => (int) $this->tugas_aktif,
            'status' => $this->status,
        ];
    }
}

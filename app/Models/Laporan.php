<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Laporan extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'menunggu',
        'proses' => 'diproses',
        'selesai' => 'selesai',
        'ditolak' => 'ditolak',
    ];

    public const STATUES = self::STATUSES;

    public const CATEGORIES = [
        'Infrastruktur',
        'Kebersihan',
        'Fasilitas Publik',
        'Keamanan',
        'Lainnya',
    ];

    protected $fillable = [
        'kode',
        'judul',
        'deskripsi',
        'kategori',
        'rt_rw',
        'lokasi',
        'tanggal',
        'foto',
        'status',
        'tanggapan',
        'petugas_responder',
        'foto_selesai',
        'history',
        'comments',
        'pelapor_id',
    ];

    protected $attributes = [
        'status' => 'pending',
        'kategori' => 'Infrastruktur',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $laporan): void {
            if (blank($laporan->kode)) {
                $laporan->kode = static::generateUniqueKode($laporan->tanggal);
            }

            if ($laporan->history === null) {
                $timestamp = now()->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB';
                $laporan->history = [
                    [
                        'id' => (int) (microtime(true) * 1000),
                        'type' => 'status',
                        'timestamp' => $timestamp,
                        'title' => 'Pengaduan diterima',
                        'description' => 'Laporan masuk ke antrean verifikasi.',
                    ],
                ];
            }

            if ($laporan->comments === null) {
                $laporan->comments = [];
            }
        });
    }

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'history' => 'array',
            'comments' => 'array',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function statusLabel(): string
    {
        return ucfirst(strtolower((string) $this->status));
    }

    public function statusDescription(): string
    {
        return match (strtolower((string) $this->status)) {
            'proses' => 'pengaduan sedang ditindaklanjuti',
            'selesai' => 'pengaduan telah selesai ditangani',
            'ditolak' => 'pengaduan ditolak setelah peninjauan admin',
            default => 'pengaduan menunggu peninjauan admin',
        };
    }

    public static function generateUniqueKode(mixed $tanggal = null): string
    {
        $year = $tanggal instanceof Carbon
            ? $tanggal->format('Y')
            : (filled($tanggal) ? Carbon::parse($tanggal)->format('Y') : now()->format('Y'));

        $prefix = "REP-{$year}-";
        $existingCodes = static::query()
            ->where('kode', 'like', $prefix.'%')
            ->pluck('kode');

        $maxSeq = 0;

        foreach ($existingCodes as $code) {
            if (preg_match('/(\d+)$/', (string) $code, $matches) === 1) {
                $maxSeq = max($maxSeq, (int) $matches[1]);
            }
        }

        return $prefix.str_pad((string) ($maxSeq + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, mixed>
     */
    public function toFrontendArray(bool $publicOnly = false): array
    {
        $tanggalFormatted = $this->tanggal instanceof Carbon
            ? $this->tanggal->locale('id')->translatedFormat('d M Y')
            : now()->format('d M Y');

        $tanggalIso = $this->tanggal instanceof Carbon
            ? $this->tanggal->toDateString()
            : now()->toDateString();

        return [
            'dbId' => (int) $this->id,
            'id' => $this->kode ?: 'REP-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT),
            'kode' => $this->kode ?: 'REP-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT),
            'pelaporId' => $publicOnly ? null : (int) $this->pelapor_id,
            'pelapor' => $this->pelapor?->name ?? 'Warga Terdaftar',
            'judul' => $this->judul,
            'kategori' => $this->kategori ?: 'Infrastruktur',
            'rtRw' => $this->rt_rw ?: ($this->pelapor?->rt_rw ?? 'RT 01 / RW 01'),
            'lokasi' => $this->lokasi ?: 'Wilayah Layanan Setempat',
            'deskripsi' => $this->deskripsi,
            'tanggal' => $tanggalFormatted,
            'tanggalIso' => $tanggalIso,
            'status' => $this->statusLabel(),
            'foto' => (string) ($this->foto ?? ''),
            'tanggapan' => (string) ($this->tanggapan ?? ''),
            'petugasResponder' => (string) ($this->petugas_responder ?? ''),
            'fotoSelesai' => (string) ($this->foto_selesai ?? ''),
            'comments' => $publicOnly ? [] : ($this->comments ?? []),
            'history' => $this->history ?? [],
        ];
    }
}

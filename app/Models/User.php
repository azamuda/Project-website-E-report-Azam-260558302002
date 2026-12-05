<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'nik', 'password', 'alamat', 'kelurahan', 'rt_rw', 'no_whatsapp', 'foto', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $attributes = ['role' => 'warga'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'pelapor_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function initials(): string
    {
        if ($this->isAdmin()) {
            return 'AD';
        }

        $words = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            if ($word !== '') {
                $initials .= mb_strtoupper(mb_substr($word, 0, 1));
            }
        }

        return mb_substr($initials !== '' ? $initials : 'WG', 0, 2);
    }

    public function domisili(): string
    {
        if (filled($this->alamat)) {
            return (string) $this->alamat;
        }

        $parts = array_filter([
            $this->rt_rw,
            $this->kelurahan ? 'Kelurahan '.$this->kelurahan : null,
        ]);

        return $parts !== [] ? implode(' ', $parts) : 'Wilayah Layanan E-Report';
    }

    public function dashboardRoute(): string
    {
        return $this->isAdmin()
            ? route('admin.dashboard')
            : route('warga.dashboard');
    }

    /**
     * @return array{id: int, nama: string, nik: string, email: string, phone: string, kelurahan: string, rtRw: string, domisili: string, role: string, initial: string, avatar: string}
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => (int) $this->id,
            'nama' => $this->name,
            'nik' => (string) ($this->nik ?? ''),
            'email' => $this->email,
            'phone' => (string) ($this->no_whatsapp ?? ''),
            'kelurahan' => (string) ($this->kelurahan ?? ''),
            'rtRw' => (string) ($this->rt_rw ?? ''),
            'domisili' => $this->domisili(),
            'role' => $this->role,
            'initial' => $this->initials(),
            'avatar' => (string) ($this->foto ?? ''),
        ];
    }
}

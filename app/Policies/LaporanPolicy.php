<?php

namespace App\Policies;

use App\Models\Laporan;
use App\Models\User;

class LaporanPolicy
{
    public function update(User $user, Laporan $laporan): bool
    {
        return $user->isAdmin() || ($laporan->pelapor_id === $user->id && $laporan->status === 'pending');
    }

    public function delete(User $user, Laporan $laporan): bool
    {
        return $user->isAdmin() || ($laporan->pelapor_id === $user->id && $laporan->status === 'pending');
    }

    public function respond(User $user, Laporan $laporan): bool
    {
        return $user->isAdmin();
    }

    public function comment(User $user, Laporan $laporan): bool
    {
        return $user->isAdmin() || $laporan->pelapor_id === $user->id;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        if (Laporan::query()->count() >= 20) {
            Petugas::syncActiveTaskCounts();

            return;
        }

        $budi = User::query()->where('email', 'budi@warga.id')->first()
            ?? User::query()->where('role', 'warga')->first()
            ?? User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@warga.id']);

        $siti = User::query()->where('email', 'siti@warga.id')->first() ?? $budi;
        $wargaIds = User::query()->where('role', 'warga')->pluck('id')->all();

        $flagship = [
            [
                'pelapor_id' => $budi->id,
                'judul' => 'Jalan Utama Berlubang Parah',
                'kategori' => 'Infrastruktur',
                'rt_rw' => 'RT 03 / RW 04',
                'lokasi' => 'Jl. Raya Sukaraja No. 45',
                'deskripsi' => 'Terdapat lubang berdiameter 60cm yang sangat membahayakan pengguna jalan terutama saat hujan lebat.',
                'tanggal' => now()->subDays(2)->toDateString(),
                'status' => 'pending',
                'foto' => 'https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=800&q=80',
                'tanggapan' => null,
                'petugas_responder' => null,
                'history' => [
                    ['id' => 1, 'type' => 'status', 'timestamp' => now()->subDays(2)->format('d M Y, 08:30').' WIB', 'title' => 'Pengaduan diterima', 'description' => 'Laporan masuk ke antrean verifikasi.'],
                    ['id' => 2, 'type' => 'status', 'timestamp' => now()->subDays(2)->format('d M Y, 09:15').' WIB', 'title' => 'Status: Pending', 'description' => 'Menunggu verifikasi petugas.'],
                ],
                'comments' => [],
            ],
            [
                'pelapor_id' => $siti->id,
                'judul' => 'Penumpukan Sampah Liar',
                'kategori' => 'Kebersihan',
                'rt_rw' => 'RT 01 / RW 02',
                'lokasi' => 'Area Dekat Lapangan Warga RT 03',
                'deskripsi' => 'Sampah belum diangkut armada kebersihan selama 4 hari sehingga menebar bau tidak sedap dan mengganggu aktivitas warga.',
                'tanggal' => now()->subDays(5)->toDateString(),
                'status' => 'proses',
                'foto' => 'https://images.unsplash.com/photo-1530587191325-3db32d826c18?auto=format&fit=crop&w=800&q=80',
                'tanggapan' => 'Tim kebersihan DLH telah menerjunkan armada pengangkut menuju lokasi untuk pembersihan menyeluruh.',
                'petugas_responder' => 'Dewi Lestari',
                'history' => [
                    ['id' => 1, 'type' => 'status', 'timestamp' => now()->subDays(5)->format('d M Y, 07:40').' WIB', 'title' => 'Pengaduan diterima', 'description' => 'Laporan masuk ke antrean verifikasi.'],
                    ['id' => 2, 'type' => 'status', 'timestamp' => now()->subDays(4)->format('d M Y, 10:05').' WIB', 'title' => 'Status: Proses', 'description' => 'Dewi Lestari mulai menangani laporan.'],
                ],
                'comments' => [
                    ['id' => 1, 'author' => 'Siti Aminah', 'role' => 'warga', 'timestamp' => now()->subDays(4)->format('d M Y, 11:00').' WIB', 'message' => 'Terima kasih, mohon sekalian disediakan tempat sampah sementara di sudut lapangan.'],
                ],
            ],
            [
                'pelapor_id' => $budi->id,
                'judul' => 'Lampu PJU Padam Total',
                'kategori' => 'Fasilitas Publik',
                'rt_rw' => 'RT 04 / RW 01',
                'lokasi' => 'Jl. Melati Utama Blok B',
                'deskripsi' => 'Dua tiang penerangan jalan mati sejak kemarin malam mengakibatkan jalanan sangat gelap dan rawan kecelakaan.',
                'tanggal' => now()->subDays(12)->toDateString(),
                'status' => 'selesai',
                'foto' => 'https://images.unsplash.com/photo-1509114397022-ed747cca3f65?auto=format&fit=crop&w=800&q=80',
                'tanggapan' => 'Petugas teknis PJU telah mengganti lampu LED dan komponen MCB yang rusak. Seluruh titik sudah menyala normal.',
                'petugas_responder' => 'Arif Hidayat',
                'history' => [
                    ['id' => 1, 'type' => 'status', 'timestamp' => now()->subDays(12)->format('d M Y, 19:20').' WIB', 'title' => 'Pengaduan diterima', 'description' => 'Laporan masuk ke antrean verifikasi.'],
                    ['id' => 2, 'type' => 'status', 'timestamp' => now()->subDays(11)->format('d M Y, 08:15').' WIB', 'title' => 'Status: Proses', 'description' => 'Tim teknis melakukan pemeriksaan lokasi.'],
                    ['id' => 3, 'type' => 'status', 'timestamp' => now()->subDays(11)->format('d M Y, 14:30').' WIB', 'title' => 'Status: Selesai', 'description' => 'Penanganan selesai dan divalidasi petugas.'],
                ],
                'comments' => [],
            ],
        ];

        foreach ($flagship as $item) {
            if (Laporan::query()->count() >= 20) {
                break;
            }
            Laporan::query()->create($item);
        }

        $samples = [
            ['Drainase Tersumbat di Pertigaan', 'Infrastruktur', 'proses', 'Rizky Pratama'],
            ['Pohon Tumbang Menutup Bahu Jalan', 'Kebersihan', 'selesai', 'Dewi Lestari'],
            ['Tutup Gorong-Gorong Besi Hilang', 'Infrastruktur', 'pending', null],
            ['Pos Ronda Butuh Perbaikan Atap', 'Keamanan', 'proses', 'Rizky Pratama'],
            ['Bak Sampah Umum RW 02 Penuh', 'Kebersihan', 'proses', 'Dewi Lestari'],
            ['Halte Sekolah Atapnya Bocor', 'Fasilitas Publik', 'selesai', 'Arif Hidayat'],
            ['Marka Zebra Cross Mulai Memudar', 'Fasilitas Publik', 'pending', null],
            ['Saluran Irigasi Meluap Saat Hujan', 'Infrastruktur', 'selesai', 'Rizky Pratama'],
            ['Lampu Taman Warga Berkedip', 'Fasilitas Publik', 'selesai', 'Arif Hidayat'],
            ['Tumpukan Puing Proyek di Trotoar', 'Kebersihan', 'ditolak', null],
            ['CCTV Gang Mawar Tidak Aktif', 'Keamanan', 'pending', null],
            ['Jalan Setapak RT 05 Licin Berlumut', 'Infrastruktur', 'selesai', 'Rizky Pratama'],
            ['Rambu Dilarang Parkir Miring', 'Fasilitas Publik', 'selesai', 'Arif Hidayat'],
            ['Kabel Provider Menjuntai Rendah', 'Keamanan', 'proses', 'Rizky Pratama'],
            ['Rumput Liar Menutupi Bahu Jalan', 'Kebersihan', 'selesai', 'Dewi Lestari'],
            ['Pipa PDAM Bocor di Dekat Gardu', 'Infrastruktur', 'selesai', 'Rizky Pratama'],
            ['Pagar Lapangan Olahraga Rusak', 'Fasilitas Publik', 'pending', null],
        ];

        $monthsBackOffsets = [0, 0, 1, 1, 1, 2, 2, 2, 3, 3, 3, 4, 4, 4, 5, 5, 5];

        foreach ($samples as $index => [$judul, $kategori, $status, $responder]) {
            if (Laporan::query()->count() >= 20) {
                break;
            }

            $monthsBack = $monthsBackOffsets[$index] ?? ($index % 6);
            $date = now()->subMonths($monthsBack)->subDays(($index * 3) % 20);
            $pelaporId = $wargaIds[$index % max(1, count($wargaIds))] ?? $budi->id;

            Laporan::query()->create([
                'pelapor_id' => $pelaporId,
                'judul' => $judul,
                'kategori' => $kategori,
                'rt_rw' => sprintf('RT %02d / RW %02d', ($index % 6) + 1, ($index % 4) + 1),
                'lokasi' => 'Jl. Lingkungan Indah No. '.(10 + $index * 3),
                'deskripsi' => "Laporan warga terkait {$judul}. Mohon segera dilakukan pengecekan lapangan dan tindak lanjut sesuai prioritas wilayah.",
                'tanggal' => $date->toDateString(),
                'status' => $status,
                'tanggapan' => match ($status) {
                    'selesai' => 'Penanganan lapangan telah selesai dilakukan dan kondisi kembali aman.',
                    'proses' => 'Tim petugas sedang melakukan tindak lanjut di titik lokasi.',
                    'ditolak' => 'Laporan di luar kewenangan wilayah atau merupakan area proyek pribadi.',
                    default => null,
                },
                'petugas_responder' => $responder,
            ]);
        }

        Petugas::syncActiveTaskCounts();
    }
}

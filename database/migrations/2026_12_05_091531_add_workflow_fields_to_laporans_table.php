<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->string('kode', 32)->nullable()->unique()->after('id');
            $table->string('kategori', 60)->default('Infrastruktur')->index()->after('deskripsi');
            $table->string('rt_rw', 80)->nullable()->after('kategori');
            $table->string('lokasi', 255)->nullable()->after('rt_rw');
            $table->text('tanggapan')->nullable()->after('status');
            $table->string('petugas_responder', 120)->nullable()->after('tanggapan');
            $table->text('foto_selesai')->nullable()->after('petugas_responder');
            $table->json('history')->nullable()->after('foto_selesai');
            $table->json('comments')->nullable()->after('history');
            $table->text('foto')->nullable()->change();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE laporans DROP CONSTRAINT IF EXISTS laporans_status_check');
            DB::statement("ALTER TABLE laporans ADD CONSTRAINT laporans_status_check CHECK (status IN ('pending', 'proses', 'selesai', 'ditolak'))");
        } else {
            Schema::table('laporans', function (Blueprint $table) {
                $table->string('status', 20)->default('pending')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE laporans DROP CONSTRAINT IF EXISTS laporans_status_check');
            DB::statement("ALTER TABLE laporans ADD CONSTRAINT laporans_status_check CHECK (status IN ('pending', 'proses', 'selesai'))");
        }

        Schema::table('laporans', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropIndex(['kategori']);
            $table->dropColumn([
                'kode',
                'kategori',
                'rt_rw',
                'lokasi',
                'tanggapan',
                'petugas_responder',
                'foto_selesai',
                'history',
                'comments',
            ]);
            $table->string('foto')->nullable()->change();
        });
    }
};

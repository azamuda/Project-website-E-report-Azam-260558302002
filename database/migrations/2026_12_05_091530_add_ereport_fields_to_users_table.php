<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->index()->after('email');
            $table->string('kelurahan', 100)->nullable()->after('alamat');
            $table->string('rt_rw', 50)->nullable()->after('kelurahan');
            $table->text('foto')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['nik']);
            $table->dropColumn(['nik', 'kelurahan', 'rt_rw']);
            $table->string('foto')->nullable()->change();
        });
    }
};

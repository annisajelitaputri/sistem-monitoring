<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kolom baru
        Schema::table('gurus', function (Blueprint $table) {
            if (!Schema::hasColumn('gurus', 'urutan'))        $table->unsignedInteger('urutan')->default(0);
            if (!Schema::hasColumn('gurus', 'tampil_di_web')) $table->boolean('tampil_di_web')->default(true);
            if (!Schema::hasColumn('gurus', 'jenis_kelamin')) $table->string('jenis_kelamin', 1)->nullable();
            if (!Schema::hasColumn('gurus', 'pendidikan'))    $table->string('pendidikan')->nullable();
            if (!Schema::hasColumn('gurus', 'bio'))           $table->text('bio')->nullable();
        });

        // 2. Ubah jabatan & mapel agar bisa menyimpan JSON (lintas MySQL & PostgreSQL)
        $driver = DB::getDriverName();
        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE gurus ALTER COLUMN jabatan TYPE TEXT, ALTER COLUMN jabatan DROP NOT NULL');
            DB::statement('ALTER TABLE gurus ALTER COLUMN mapel TYPE TEXT, ALTER COLUMN mapel DROP NOT NULL');
        } elseif ($driver === 'mysql') {
            DB::statement('ALTER TABLE gurus MODIFY jabatan TEXT NULL');
            DB::statement('ALTER TABLE gurus MODIFY mapel TEXT NULL');
        }

        // 3. Data lama diubah jadi daftar berisi satu item
        DB::table('gurus')->get()->each(function ($guru) {
            DB::table('gurus')->where('id', $guru->id)->update([
                'jabatan' => json_encode($guru->jabatan ? [$guru->jabatan] : [], JSON_UNESCAPED_UNICODE),
                'mapel'   => json_encode($guru->mapel ? [$guru->mapel] : [], JSON_UNESCAPED_UNICODE),
            ]);
        });
    }

    public function down(): void
    {
        // Kembalikan ke teks biasa (ambil item pertama)
        DB::table('gurus')->get()->each(function ($guru) {
            $jabatan = json_decode($guru->jabatan, true)[0] ?? null;
            $mapel   = json_decode($guru->mapel, true)[0] ?? null;

            DB::table('gurus')->where('id', $guru->id)->update([
                'jabatan' => $jabatan,
                'mapel'   => $mapel,
            ]);
        });

        Schema::table('gurus', function (Blueprint $table) {
            $table->dropColumn(['urutan', 'tampil_di_web', 'jenis_kelamin', 'pendidikan', 'bio']);
        });
    }
};
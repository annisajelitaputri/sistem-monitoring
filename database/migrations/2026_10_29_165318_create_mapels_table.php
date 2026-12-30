<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mapels')) {
            Schema::create('mapels', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->timestamps();
            });
            return;
        }

        if (Schema::hasColumn('mapels', 'kode')) {
            Schema::table('mapels', function (Blueprint $table) {
                $table->dropUnique(['kode']);
                $table->dropColumn('kode');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mapels');
    }
};
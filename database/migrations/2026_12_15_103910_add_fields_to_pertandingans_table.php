<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            $table->string('id_event')->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_event');
            $table->date('tanggal');
            $table->string('tempat');
            $table->string('penanggung_jawab');
        });
    }

    public function down(): void
    {
        Schema::table('pertandingans', function (Blueprint $table) {
            $table->dropUnique(['id_event']);

            $table->dropColumn([
                'id_event',
                'gambar',
                'nama_event',
                'tanggal',
                'tempat',
                'penanggung_jawab',
            ]);
        });
    }
};

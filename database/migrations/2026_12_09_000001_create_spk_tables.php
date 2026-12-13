<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add role column to users if not exists
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'mahasiswa'])->default('mahasiswa')->after('password');
            });
        }

        Schema::create('alternatif', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('varian')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->enum('atribut', ['cost', 'benefit']);
            $table->enum('tipe_input', ['angka', 'skor_1_5'])->default('angka');
            $table->decimal('bobot', 8, 4);
            $table->decimal('bobot_desimal', 8, 4)->default(0);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained('alternatif')->onDelete('cascade');
            $table->foreignId('kriteria_id')->constrained('kriteria')->onDelete('cascade');
            $table->decimal('nilai', 14, 2);
            $table->timestamps();

            $table->unique(['alternatif_id', 'kriteria_id']);
        });

        Schema::create('hasil', function (Blueprint $table) {
            $table->id();
            $table->string('sesi_id')->default('preset');
            $table->foreignId('alternatif_id')->constrained('alternatif')->onDelete('cascade');
            $table->decimal('d_plus', 10, 6);
            $table->decimal('d_minus', 10, 6);
            $table->decimal('nilai_v', 10, 6);
            $table->integer('peringkat');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('riwayat_uji_bobot', function (Blueprint $table) {
            $table->id();
            $table->string('nama_skenario');
            $table->json('komposisi_bobot_json');
            $table->json('hasil_ringkas_json');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_uji_bobot');
        Schema::dropIfExists('hasil');
        Schema::dropIfExists('nilai');
        Schema::dropIfExists('kriteria');
        Schema::dropIfExists('alternatif');
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};

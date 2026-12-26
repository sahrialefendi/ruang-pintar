<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nidn', 30)->unique();
            $table->string('nama', 150);
            $table->string('bidang_keahlian', 150)->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nim', 30)->unique();
            $table->string('nama', 150);
            $table->string('program_studi', 100);
            $table->unsignedSmallInteger('angkatan');
            $table->string('jenis_kelamin', 20)->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')
                ->constrained('dosen')
                ->restrictOnDelete();

            $table->string('kode_mk', 30)->unique();
            $table->string('nama_mk', 150);
            $table->unsignedTinyInteger('semester');
            $table->unsignedTinyInteger('sks');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])
                ->default('aktif');
            $table->timestamps();

            $table->index(['semester', 'status']);
        });

        Schema::create('pendaftaran_mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->cascadeOnDelete();

            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliah')
                ->cascadeOnDelete();

            $table->date('tanggal_daftar');
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])
                ->default('menunggu');
            $table->timestamps();

            $table->unique(
                ['mahasiswa_id', 'mata_kuliah_id'],
                'pendaftaran_mahasiswa_mk_unique'
            );
            $table->index('status');
        });

        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliah')
                ->cascadeOnDelete();

            $table->string('judul', 255);
            $table->longText('deskripsi')->nullable();
            $table->string('file_materi')->nullable();
            $table->string('jenis_file', 30)->nullable();
            $table->date('tanggal_publikasi')->nullable();
            $table->enum('status', ['publik', 'draft'])
                ->default('draft');
            $table->timestamps();

            $table->index(['mata_kuliah_id', 'status']);
        });

        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliah')
                ->cascadeOnDelete();

            $table->string('judul', 255);
            $table->longText('deskripsi');
            $table->dateTime('deadline');
            $table->decimal('nilai_maksimal', 5, 2)->default(100);
            $table->string('lampiran')->nullable();
            $table->enum('status', ['aktif', 'draft', 'selesai'])
                ->default('draft');
            $table->timestamps();

            $table->index(['mata_kuliah_id', 'status']);
            $table->index('deadline');
        });

        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')
                ->constrained('tugas')
                ->cascadeOnDelete();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswa')
                ->cascadeOnDelete();

            $table->string('file_pengumpulan')->nullable();
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_pengumpulan')->nullable();
            $table->enum('status', [
                'tepat_waktu',
                'terlambat',
                'belum_dinilai',
                'sudah_dinilai',
            ])->default('belum_dinilai');
            $table->timestamps();

            $table->unique(
                ['tugas_id', 'mahasiswa_id'],
                'pengumpulan_tugas_mahasiswa_unique'
            );
            $table->index('tanggal_pengumpulan');
        });

        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumpulan_tugas_id')
                ->unique()
                ->constrained('pengumpulan_tugas')
                ->cascadeOnDelete();

            $table->foreignId('dosen_id')
                ->constrained('dosen')
                ->restrictOnDelete();

            $table->decimal('nilai', 5, 2);
            $table->text('feedback')->nullable();
            $table->dateTime('tanggal_penilaian')->nullable();
            $table->timestamps();

            $table->index('tanggal_penilaian');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
        Schema::dropIfExists('pengumpulan_tugas');
        Schema::dropIfExists('tugas');
        Schema::dropIfExists('materi');
        Schema::dropIfExists('pendaftaran_mata_kuliah');
        Schema::dropIfExists('mata_kuliah');
        Schema::dropIfExists('mahasiswa');
        Schema::dropIfExists('dosen');
    }
};

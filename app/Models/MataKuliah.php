<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    protected $fillable = [
        'dosen_id',
        'kode_mk',
        'nama_mk',
        'semester',
        'sks',
        'deskripsi',
        'gambar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'sks' => 'integer',
        ];
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function pendaftaranMataKuliah()
    {
        return $this->hasMany(
            PendaftaranMataKuliah::class,
            'mata_kuliah_id'
        );
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'mata_kuliah_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'mata_kuliah_id');
    }

    public function mahasiswaTerdaftar()
    {
        return $this->belongsToMany(
            Mahasiswa::class,
            'pendaftaran_mata_kuliah',
            'mata_kuliah_id',
            'mahasiswa_id'
        )->withPivot([
            'tanggal_daftar',
            'status',
        ])->withTimestamps();
    }
}

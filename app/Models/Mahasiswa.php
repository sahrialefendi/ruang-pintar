<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'user_id',
        'nim',
        'nama',
        'program_studi',
        'angkatan',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftaranMataKuliah()
    {
        return $this->hasMany(PendaftaranMataKuliah::class);
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class);
    }

    public function mataKuliahTerdaftar()
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'pendaftaran_mata_kuliah',
            'mahasiswa_id',
            'mata_kuliah_id'
        )->withPivot('tanggal_daftar', 'status')
         ->withTimestamps();
    }
}

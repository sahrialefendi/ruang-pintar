<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'mata_kuliah_id',
        'judul',
        'deskripsi',
        'deadline',
        'nilai_maksimal',
        'lampiran',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'nilai_maksimal' => 'decimal:2',
        ];
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }

    public function pengumpulan()
    {
        return $this->pengumpulanTugas();
    }
}

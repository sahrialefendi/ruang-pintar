<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';

    protected $fillable = [
        'pengumpulan_tugas_id',
        'dosen_id',
        'nilai',
        'feedback',
        'tanggal_penilaian',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'tanggal_penilaian' => 'datetime',
        ];
    }

    public function pengumpulanTugas()
    {
        return $this->belongsTo(
            PengumpulanTugas::class,
            'pengumpulan_tugas_id'
        );
    }

    // Alias agar pemanggilan pengumpulan dan pengumpulanTugas sama-sama valid.
    public function pengumpulan()
    {
        return $this->pengumpulanTugas();
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }
}

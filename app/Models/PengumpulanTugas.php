<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    use HasFactory;

    protected $table = 'pengumpulan_tugas';

    protected $fillable = [
        'tugas_id',
        'mahasiswa_id',
        'file_pengumpulan',
        'catatan',
        'tanggal_pengumpulan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengumpulan' => 'datetime',
        ];
    }

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function nilai()
    {
        return $this->hasOne(Nilai::class, 'pengumpulan_tugas_id');
    }
}

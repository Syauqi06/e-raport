<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian';
    protected $guarded = ['id'];

    public function pengajaran()
    {
        return $this->belongsTo(Pengajaran::class, 'pengajaran_id');
    }

    public function murid()
    {
        return $this->belongsTo(Murid::class, 'murid_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $nilaiAkhir = ($model->nilai_tugas * 0.20) + 
                          ($model->nilai_uts * 0.30) + 
                          ($model->nilai_uas * 0.50);
            
            $model->nilai_akhir = $nilaiAkhir;
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuktiRaport extends Model
{
    use HasFactory;

    protected $table = 'bukti_raport';
    protected $guarded = ['id'];

    public function murid()
    {
        return $this->belongsTo(Murid::class, 'murid_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }
}

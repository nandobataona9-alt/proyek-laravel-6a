<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\FakultasModel;

class ProdiModel extends Model
{
    // Nama tabel di database
    protected $table = 'prodi';
    
    // Izinkan semua kolom diisi kecuali id
    protected $guarded = ['id'];
    
    // Relasi ke Fakultas (satu prodi dimiliki oleh satu fakultas)
    public function fakultas()
    {
        return $this->belongsTo(FakultasModel::class, 'fakultas_id');
    }
}
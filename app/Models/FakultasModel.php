<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FakultasModel extends Model
{
    protected $table = 'fakultas';
    
    // Izinkan semua kolom diisi kecuali id
    protected $guarded = ['id'];
}
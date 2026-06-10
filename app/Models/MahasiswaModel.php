<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahasiswaModel extends Model
{
     protected $table = 'mahasiswa';
     protected $guarded = ['id'];

     public function prodi ()
     {
        return $this->belongsTo(ProdiModel::class,'mahasiswa_prodi_id');
     }


}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelajaran extends Model
{
    protected $table = 'pelajaran'; // Nama tabel yang benar
    protected $primaryKey = 'id_pelajaran';
    protected $fillable = ['nama_pelajaran', 'kode_pelajaran', 'id_guru'];

    public function guru(){
        return $this->belongsTo(Guru::class, 'id_guru');
    }
}
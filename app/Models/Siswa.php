<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;
    protected $table = 'siswa'; // Nama tabel yang benar
    protected $primaryKey = 'id_siswa';
    protected $fillable = ['nama_siswa', 'nis', 'jenis_kelamin', 'kelas'];

    public function nilai() {
    return $this->hasMany(Nilai::class, 'id_siswa');
}


}

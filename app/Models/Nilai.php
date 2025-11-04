<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Nilai extends Model
{
    use HasFactory;
    protected $table = 'nilai'; // Nama tabel yang benar
    protected $primaryKey = 'id_nilai';
    protected $fillable = ['id_siswa', 'id_guru', 'id_pelajaran', 'nilai_tugas', 'nilai_uts', 'nilai_uas', 'semester', 'tahun_ajaran'];

    public function siswa() {
    return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');  // id_guru benar
    }

    public function pelajaran()
    {
        return $this->belongsTo(Pelajaran::class, 'id_pelajaran'); // harus id_pelajaran
    }
}

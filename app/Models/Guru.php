<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guru extends Model
{
    use HasFactory;
    protected $table = 'guru'; // Nama tabel yang benar
    protected $primaryKey = 'id_guru';
    protected $fillable = ['nama_guru', 'nip', 'email', 'no_hp', 'alamat'];
}

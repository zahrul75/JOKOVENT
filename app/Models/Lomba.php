<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lomba extends Model
{
    use HasFactory;

    protected $table = 'tb_lomba';
    protected $primaryKey = 'id_lomba';
    public $timestamps = false;

    protected $fillable = [
        'id_penyelenggara', 
        'nama_lomba',
        'kategori_lomba',
        'nama_penyelenggara',
        'email_penyelenggara',
        'tanggal_pelaksanaan',
        'jam_pelaksanaan',
        'no_rekening',
        'biaya_lomba',
        'status_lomba',
        'gambar', 
    ];
}
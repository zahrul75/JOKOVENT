<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranLomba extends Model
{
    use HasFactory;

    protected $table = 'tb_pendaftaranlomba';
    protected $primaryKey = 'id_pendaftaran';
    public $timestamps = false; // Asumsi tidak ada kolom created_at dan updated_at

    protected $fillable = [
        'id_lomba',
        'id_pengguna', // Pastikan ini ada di fillable
        'nama_penyelenggara',
        'email_penyelenggara',
        'nama_lomba',
        'kategori_lomba',
        'tanggal_pelaksanaan',
        'jam_pelaksanaan',
        'no_rekening',
        'biaya_lomba',
        'status_lomba',
        'nama_peserta',
        'email_peserta',
        'bukti_pembayaran',
        'status_pendaftaran',
    ];


    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }


    public function lomba()
    {
        return $this->belongsTo(Lomba::class, 'id_lomba', 'id_lomba');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    use HasFactory;

    protected $table = 'tb_pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;

    // app/Models/Pengguna.php
    protected $fillable = [
        'username',
        'password',
        'nama',
        'email',
        'no_telpon',
        'profile_picture',
        'role', 
    ];

    protected $hidden = [
        'password',
    ];

    // Definisikan relasi ke model PendaftaranLomba
    public function pendaftaranLomba()
    {
        return $this->hasMany(PendaftaranLomba::class, 'id_pengguna', 'id_pengguna');
    }
}
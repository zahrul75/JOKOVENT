<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // Import ini

class Admin extends Authenticatable // Ubah extends Model menjadi Authenticatable
{
    use HasFactory;

    protected $table = 'tb_admin';
    protected $primaryKey = 'id_admin';
    public $timestamps = false; // Jika tabel tidak memiliki kolom created_at dan updated_at

    protected $fillable = [ // Tambahkan ini agar bisa di-fill saat register
        'username',
        'password',
    ];

    protected $hidden = [ // Sembunyikan password saat di-serialize
        'password',
    ];
}
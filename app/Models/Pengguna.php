<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengguna extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    const DELETED_AT = 'dihapus_pada';

    protected $fillable = [
        'id_lembaga',
        'nama_pengguna',
        'email',
        'password_hash',
        'peran',
        'status_aktif',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Beri tahu Laravel Auth kalau kolom password bernama password_hash
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class, 'id_lembaga', 'id_lembaga');
    }

    public function lembagaBinaan()
    {
        return $this->belongsToMany(Lembaga::class, 'pembina_lembaga', 'id_pengguna', 'id_lembaga')
                    ->withTimestamps();
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_pengguna', 'id_pengguna');
    }

    public function logAktivitas()
    {
        return $this->hasMany(LogAktivitas::class, 'id_pengguna', 'id_pengguna');
    }
}
<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'nik';
    protected $fillable = ['nik', 'namaLengkap', 'alamat', 'TTL', 'agama'];
    public $timestamps = false;
    public $incrementing = false;

    public function akun()
    {
        return $this->hasOne('App\Akun', 'nik', 'nik');
    }

    public function transaksi()
    {
        return $this->hasMany('App\Transaksi', 'idAnggota', 'nik');
    }
}

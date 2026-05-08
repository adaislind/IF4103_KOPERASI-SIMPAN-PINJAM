<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
    protected $table = 'akun';
    protected $primaryKey = 'idAnggota';
    protected $fillable = ['nik', 'debit', 'kredit', 'username', 'password'];
    public $timestamps = false;

    public function anggota()
    {
        return $this->belongsTo('App\Anggota', 'nik', 'nik');
    }

    public function transaksiAsal()
    {
        return $this->hasMany('App\Transaksi', 'idAnggota', 'idAnggota');
    }

    public function transaksiTujuan()
    {
        return $this->hasMany('App\Transaksi', 'idTujuan', 'idAnggota');
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'noTransaksi';
    protected $fillable = ['noTransaksi', 'jumlahUang', 'jenisTransaksi', 'mediaPembayaran', 'idAnggota', 'idTujuan'];
    public $timestamps = false;
    public $incrementing = false;

    public function anggotaAsal()
    {
        return $this->belongsTo('App\Akun', 'idAnggota', 'idAnggota');
    }

    public function anggotaTujuan()
    {
        return $this->belongsTo('App\Akun', 'idTujuan', 'idAnggota');
    }
}

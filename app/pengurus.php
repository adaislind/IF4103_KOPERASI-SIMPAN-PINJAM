<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    protected $table = 'pengurus';
    protected $primaryKey = 'idPengurus';
    protected $fillable = ['nama', 'username', 'password'];
    public $timestamps = false;
}

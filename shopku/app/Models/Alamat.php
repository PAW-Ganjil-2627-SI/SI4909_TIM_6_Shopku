<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alamat extends Model
{
    //memanggil nama tabel alamat
    protected $table = 'alamat';


    public $timestamps = false;

    protected $fillable = ['label', 'penerima', 'alamat_lengkap', 'kota', 'kodepos', 'is_utama'];
}
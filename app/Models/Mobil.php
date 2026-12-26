<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobil';
    public $timestamps = false;
    protected $fillable = ['kode_mobil','merk','model','tahun','no_polisi','harga_sewa_harian','status','keterangan'];
}

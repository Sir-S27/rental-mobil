<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    public $timestamps = false;
    protected $fillable = ['kode_pelanggan','nama','no_hp','alamat','no_ktp','keterangan'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $table = 'rental';
    public $timestamps = false;
    protected $fillable = ['pelanggan_id','user_id','mobil_id','tanggal_sewa','tanggal_kembali','total_hari','total_bayar','status','keterangan'];

    public function pelanggan() { return $this->belongsTo(Pelanggan::class); }
    public function mobil() { return $this->belongsTo(Mobil::class); }
    public function user() { return $this->belongsTo(User::class); }
}

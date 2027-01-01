<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sewa extends Model
{
    protected $table = "sewa";
    protected $primaryKey = "id";

    protected $fillable = ["no_nota", "pelanggan_id", "user_id", "tanggal", "total", "status"];

    // Supaya $sewa->tanggal bisa di-format: $sewa->tanggal->format('d/m/Y H:i')
    protected $casts = ["tanggal" => "datetime"];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, "pelanggan_id", "id");
    }

    // Kasir yang mencatat sewa
    public function user()
    {
        return $this->belongsTo(User::class, "user_id", "id");
    }

    // Satu sewa bisa berisi beberapa konsol
    public function detail()
    {
        return $this->hasMany(DetailSewa::class, "sewa_id", "id");
    }

    // Satu sewa dibayar satu kali
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, "sewa_id", "id");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
    'pendaftaran_id', 'jumlah_bayar', 'bukti_pembayaran',
    'status_verifikasi', 'tanggal_bayar',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}

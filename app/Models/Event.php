<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
    'kategori_event_id', 'judul', 'deskripsi',
    'tanggal_event', 'lokasi', 'kuota', 'harga', 'status',
    ];

    public function kategoriEvent()
    {
        return $this->belongsTo(KategoriEvent::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
}

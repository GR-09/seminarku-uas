<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriEvent extends Model
{
    protected $fillable = ['nama_kategori', 'slug'];

    public function events()
            {
            return $this->hasMany(Event::class);
            }
}
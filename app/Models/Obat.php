<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
   
    protected $table = 'obat';

   
    protected $fillable = [
        'nama_obat',
        'kategori',
        'sediaan',
        'pabrikan',
        'harga',
        'stok',
    ];
{
    return $this->hasMany(Obat::class, 'user_id');
}
}

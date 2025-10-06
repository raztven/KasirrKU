<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';


    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class, 'produk', 'id');
    }
}

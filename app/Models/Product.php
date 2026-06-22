<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = "products";
    protected $fillable = [
        'nama',
        'kode',
        'kategori',
        'satuan',
        'stok',
        'stok_minimum',
        'harga_beli',
        'harga_jual',
    ];

    public function getStatusStokAttribute():string{
        if($this->stok <= 0) return 'habis';
        if($this->stok <=$this->stok_minimum) return "menipis";
        return 'ok';
    }

}

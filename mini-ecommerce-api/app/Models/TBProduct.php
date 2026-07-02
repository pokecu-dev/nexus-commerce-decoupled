<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\ProductFactory;

class TBProduct extends Model
{
    use HasFactory;

    protected $table = 'tb_product';

    protected $primaryKey = 'ID_PRODUCT';

    protected $fillable = [
        'ID_TOKO',
        'NAMA_PRODUK',
        'HARGA',
        'KATEGORI',
        'STOK',
        'STATUS',
        'FOTO_PRODUK',
        'DESK',
        'RATING'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected static function newFactory()
    {
        return ProductFactory::new(); 
        
    }
    
}
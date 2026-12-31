<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\ProductFactory;

class TBProduct extends Model
{
    use HasFactory;

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $table = 'product';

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
        'CREATED_AT',
        'UPDATED_AT',
    ];

    protected static function newFactory()
    {
        return ProductFactory::new(); 
        
    }
    
}
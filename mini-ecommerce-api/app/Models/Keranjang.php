<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TBProduct;

class Keranjang extends Model
{
    use HasFactory;

    protected $table = 'keranjang';
    protected $primaryKey = 'ID_KERANJANG';

    protected $fillable = [
        'ID_USER', 'ID_PRODUK', 'QTY'
    ];

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    protected $with = ['produk']; 
    protected $hidden = ['created_at', 'updated_at']; 

    public function produk()
    {
        return $this->belongsTo(TBProduct::class, 'ID_PRODUCT', 'ID_PRODUCT');
    }
}

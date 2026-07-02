<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\StoreFactory;

class Store extends Model
{
    use HasFactory;


    protected $table = 'list_toko';

    
    protected $primaryKey = 'ID';
}

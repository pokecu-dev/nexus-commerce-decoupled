<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Database\Factories\StoreFactory;

class Store extends Model
{
    use HasFactory;


    protected $table = 'store';

    const CREATED_AT = 'CREATED_AT';
    const UPDATED_AT = 'UPDATED_AT';

    
    protected $primaryKey = 'ID';
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\TBProduct;
use Illuminate\Support\Facades\DB;

class EditController extends Controller
{
    public function edit(Request $request){
        
        $id_product = $request->input('id_product');

        // $product = DB::table('product')->where()

    }
}

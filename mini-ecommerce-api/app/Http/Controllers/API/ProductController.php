<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{

    public function AllProduct(){

        $product = DB::table('tb_product')->get();

        if(!$product){
            return response()->json([
                'status' => 'error',
                'message' => 'database bermasalah'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'data berhasil di ambil',
            'data' => $product
        ]);

    }

    public function ActiveProduct() {
        $product = DB::table('tb_product')->where('STATUS','tersedia')->get();
        
        if(!$product){
            return response()->json([
                'status' => 'error',
                'message' => 'data tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'data berhasil di ambil',
            'data' => $product
        ]);
    }

    public function SellerProduct(Request $request) {
       $user = UserController::UserByToken($request->bearerToken());

       $store = DB::table('list_toko')->where('ID_PENJUAL',$user->ID)->first();

       if(!$store){
        return response()->json([
            'status' => 'error',
            'message' => 'store tidak ditemukan'
        ]);
       }

       $product = DB::table('tb_product')->where('ID_TOKO',$store->ID)->get();

       if(!$product){
        return response()->json([
            'status' => 'error',
            'message' => 'product tidak ditemukan'
        ]);
       }

       return response()->json([
        'status' => 'success',
        'message' => 'data berhasil di ambil',
        'data' => $product
       ]);

    }
}

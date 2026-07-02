<?php

namespace App\Http\Controllers\API\Pembeli;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function AddToCart(Request $request){

        $token = $request->bearerToken();

        $idProduct = $request->input('id_product');
        $qty = $request->input('qty');

        if(!$idProduct || !$qty || $qty <= 0){
            return response()->json([
                'status' => 'error',
                'message' => 'input data tidak lengkap',
                'data' => $idProduct . " : " . $qty
            ],200);
        }

        $user = DB::table('users')->where('TOKEN',$token)->first();
        $product = DB::table('tb_product')->where('ID_PRODUCT',$idProduct)->first();
        
        if(!$product){
            return response()->json([
                'status' => 'error',
                'message' => 'data product tidak ditemukan'
            ]);
        }
        if($qty > $product->STOK){
            return response()->json([
                'status' => 'error',
                'message' => 'input melebihi stoct yang tersedia'
            ]);
        }

        $keranjang = DB::table('keranjang')->where('ID_USER',$user->ID)->where('ID_PRODUCT',$idProduct)->first();

        if($keranjang){
            $qtyBaru = $qty + $keranjang->QTY;
            
            DB::table('keranjang')
                ->where('ID_USER',$user->ID)
                ->where('ID_PRODUCT',$idProduct)
                ->update(['QTY' => $qtyBaru]);

            return response()->json([
                'status' => 'succes',
                'message' => 'qty berhasil di tambah'
            ]);
        }


        DB::table('keranjang')
            ->insert([
                'ID_USER' => $user->ID,
                'ID_PRODUCT' => $product->ID_PRODUCT,
                'QTY' => $qty,
                'CREATED_AT' => now()
                ]);

        $check = DB::table('keranjang')->where('ID_USER',$user->ID)->where('ID_PRODUCT',$idProduct)->first();

        if(!$check){
            return response()->json([
                'status' => 'error',
                'message' => 'database error'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $check
        ]);
        


    }

    public function ShowCart(Request $request){
        $token = $request->bearerToken();

        $user = UserController::UserByToken($token);

        $keranjang = DB::table('keranjang')->where('ID_USER',$user->ID)->first();

        if(!$keranjang){
            return response()->json([
                'status' => 'error',
                'message' => 'keranjang kosonk:D'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'daftar keranjang user berhasil di ambil',
            'data' => $keranjang
        ]);
    }
}

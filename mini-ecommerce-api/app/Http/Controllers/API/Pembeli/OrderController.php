<?php

namespace App\Http\Controllers\API\pembeli;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use PHPUnit\Logging\OpenTestReporting\Status;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function OrdersDetails(Request $request){
        $user = UserController::UserByToken($request->bearerToken());
        $data = $request->item_list;

        if(!$data){
            return response()->json([
                'status' => 'error',
                'message' => 'data kosong'
            ]);
        }

        $totalHarga = 0;

        foreach ($data as $data){
            $product = DB::table('product')->where('ID_PRODUCT',$data['id'])->first();
            $qty = $data['qty'];

            $harga = 0;
            if($product){
                $harga = $qty * $product->HARGA;

                $totalHarga += $harga;
            }

        }
        return response()->json([
            'message' => 'testing:v',
            'data' => $totalHarga
        ]);

        
    }

    public function Checkout(Request $request){
        
    }
}

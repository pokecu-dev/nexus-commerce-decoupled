<?php

namespace App\Http\Controllers\API\pembeli;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use PHPUnit\Logging\OpenTestReporting\Status;
use Illuminate\Support\Facades\DB;
use App\Models\TBProduct;
use Illuminate\Cache\RetrievesMultipleKeys;
use Illuminate\Database\Eloquent\JsonEncodingException;

class OrderController extends Controller
{

    public function Items(Request $request){
        $user = UserController::UserByToken($request->bearerToken());
        $itemList = $request->item_list;
        $productArr = [];

        if(!$itemList) return null;

        foreach ($itemList as $data){
            $product = DB::table('product')->where('ID',$data['id'])->first();
            $qty = $data['qty'];

            if($product){
                $productData = [
                    'id' => $product->ID,
                    'name' => $product->NAMA_PRODUK,
                    'price' => $product->HARGA,
                    'qty' => $data['qty'],
                    'subtotal' => $product->HARGA * $data['qty']
                ];

                $productArr[] = $productData;
            }

        }
        return $productArr;

    }

    public function totalPrice(Request $request){
        $user = UserController::UserByToken($request->bearerToken());
        $data = $request->item_list;
        $totalHarga = 0;
        
        if(!$data) return null;

        foreach ($data as $data){
            $product = DB::table('product')->where('ID',$data['id'])->first();
            $qty = $data['qty'];

            $harga = 0;
            if($product){
                $harga = $qty * $product->HARGA;

                $totalHarga += $harga;
            }

        }
        return $totalHarga;

    }

    public function Store(Request $request){
        $list = $request->item_list;

        $productId = array_column($list, 'id');
        $product = DB::table('product');
        $firstProduct = $product->select('ID_TOKO')->whereIn('ID',$productId)->first();

        if(!$firstProduct) return null;

        $storeId = $firstProduct->ID_TOKO;
        $store = DB::table('store')->where('ID',$storeId)->first();
        
        return $store;
    }

    public function OrdersDetails(Request $request){
        $user = UserController::UserByToken($request->bearerToken());
        $price = OrderController::totalPrice($request);
        $store = OrderController::Store($request);
        $items = OrderController::Items($request);
        if(!$price){
            return response()->json([
                'status' => 'error',
                'message' => 'data kosong'
            ]);
        }
        if(!$store){
            return response()->json([
                'status' => 'error'
            ]);
        }

        $storeId = $store->ID;
        $storeName = $store->STORE_NAME;
        $address = $user->ADDRESS;
        $paymentOPTS = json_decode($store->PAYMENT_OPTS);



        return response()->json([
            'message' => 'testing:v',
            'data' => [
                'store_id' => $storeId,
                'store_name' => $storeName,
                'address' => $address,
                'payment_opts' => $paymentOPTS,
                'total' => $price,
                'items' => $items
            ]

        ]);

    }

    public function Checkout(Request $request){
        $user = UserController::UserByToken($request->bearerToken());
    }
}

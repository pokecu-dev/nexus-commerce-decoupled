<?php

namespace App\Http\Controllers\API\pembeli;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;
use App\Models\TBProduct;

use PHPUnit\Logging\OpenTestReporting\Status;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Cache\RetrievesMultipleKeys;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class OrderController extends Controller
{

    // helper:D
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
        if(!$list) return null;
        $productIds = array_column($list, 'id');
        $storeIds = DB::table('product')->whereIn('ID', $productIds)->pluck('ID_TOKO')->toArray();
        if(!$storeIds) return null;

        if(count(array_unique($storeIds)) > 1) return "store_id";

        $storeId = $storeIds[0];
        $store = DB::table('store')->where('ID',$storeId)->first();

        return $store;
    }

    // main
    public function OrdersDetails(Request $request){
        $user = UserController::UserByToken($request->bearerToken());
        $price = OrderController::totalPrice($request);
        $store = OrderController::Store($request);
        $items = OrderController::Items($request);
        
        if(!$store){
            return response()->json([
                'status' => 'error'
            ]);
        }
        if($store === "store_id"){
            return response()->json([
                'status' => 'error',
                'message' => 'toko berbeda'
            ]);
        }
        if(!$price){
            return response()->json([
                'status' => 'error',
                'message' => 'data kosong'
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
        $store = OrderController::Store($request);
        $items = OrderController::Items($request);
        $price = OrderController::totalPrice($request);
        $shipping = $request->input('shipping') ?? $user->ADDRESS;
        $notes = $request->input('notes') ?? "none";

        if(!$store){
            return response()->json([
                'status' => 'error'
            ]);
        }
        if($store === "store_id"){
            return response()->json([
                'status' => 'error',
                'message' => 'toko berbeda'
            ]);
        }
        if(!$price){
            return response()->json([
                'status' => 'error',
                'message' => 'data kosong'
            ]);
        }
        if(!$shipping){
            return response()->json([
                'status' => 'error',
                'message' => 'address kosong'
            ]);
        }

        $storeId = $store->ID;
        $storeName = $store->STORE_NAME;
        $address = $user->ADDRESS;
        $paymentOPTS = $request->input('payment');
        
        $date = Carbon::now()->format('Ymd');
        $random = strtoupper(Str::random(5));

        $OrderCode = 'NCD/' . $date . '/' . $random;

        // db order
        $orderId = DB::table('orders')->insertGetId([
            'ORDER_CODE' => $OrderCode,
            'USER_ID' => $user->ID,
            'STORE_ID' => $storeId,
            'PAYMENT_METHOD' => $paymentOPTS,
            'TOTAL_PRICE' => $price,
            'STATUS' => 'pending',
            'SHIPPING_ADDRESS' => $shipping,
            'NOTES' => $notes,
            'CREATED_AT' => now(),
            'UPDATED_AT' => now()
        ]);

        
        foreach ($items as $product) {
            DB::table('orders_details')->insert([
                'ORDER_ID'   => $orderId, 
                'PRODUCT_NAME' => $product['name'],
                'PRODUCT_ID' => $product['id'],
                'QTY'        => $product['qty'],
                'PRICE'      => $product['price'],
                'SUBTOTAL'   => $product['subtotal'],
                'CREATED_AT' => now(),
                'UPDATED_AT' => now()
            ]);
        }

        $orderData = DB::table('orders')->where('ID',$orderId)->get();
        $detailsData = DB::table('orders_details')->where('ORDER_ID',$orderId)->get();

        if(!$orderData || !$detailsData){
            return response()->json([
                'status' => 'error',
                'message' => 'database bermasalah'
            ]);
        }

        return response()->json([
            'status' => 'tes',
            'data' => [
                'order' => $orderData,
                'details' => $detailsData

            ]
        ]);

    }

    public function CancelOrders(Request $request, $id){
        $user = UserController::UserByToken($request->bearerToken());
        if(!$id){
            return response()->json([
                'status' => 'error',
                'message' => 'id kosong'
            ]);
        }
        $order = DB::table('orders')->where('ID',$id)->where('USER_ID',$user->ID)->update([
            'STATUS' => 'DIBATALKAN'
        ]);
        if(!$order){
            return response()->json([
                'status' => 'error',
                'message' => 'data tidak ditemukan'
            ]);
        }

        // $order->STATUS = 'DIBATALKAN';


        return response()->json([
            'status' => 'testing',
            'data' => $id,
            'dataD' => $order
        ]);

    }

    public function MyOrders(Request $request,$id = null,$status = null){
        $user = UserController::UserByToken($request->bearerToken());
        $request->validate([
            'status' => 'nullable|in:pending,processing,completed,cancelled'
        ]);
        $status = ctype_upper($request->input('status') ?? $request->query('status'));
        $orders = DB::table('orders')
            ->join('orders_details', 'orders.ID', '=', 'orders_details.ORDER_ID')
            ->select(
                'orders.ID as ORDER_ID',
                'orders.ORDER_CODE',
                'orders.PAYMENT_METHOD',
                'orders.TOTAL_PRICE',
                'orders.STATUS',
                'orders.SHIPPING_ADDRESS',
                'orders.NOTES',
                'orders.CREATED_AT as ORDER_DATE',

                // Kolom dari tabel orders_details
                'orders_details.ID as DETAIL_ID',
                'orders_details.PRODUCT_ID',
                'orders_details.PRODUCT_NAME',
                'orders_details.PRICE',
                'orders_details.QTY',
                'orders_details.SUBTOTAL'
            )
            ->where('orders.USER_ID', $user->ID)
            
            ->when($status, function ($query, $status) {
                return $query->where('orders.STATUS', $status);
            })
            ->orderBy('orders.CREATED_AT', 'desc')
            ->paginate(10);
         
        return response()->json($orders);
    }
}

<?php

use App\Http\Controllers\API\Pembeli\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\AuthManager;

// import controller:D
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\UpdateAccountController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\Pembeli\OrderController;
use App\Http\Controllers\API\penjual\AddProductController;

// use App\Http\Controllers\penjual\AddProductController as PenjualAddProductController;

use function PHPUnit\Framework\isInt;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::get('/produk', function (){
//     return response()->json([
//         'status' => 'success',
//         'message' => 'data produk berhasil di ambil dari be laravel!',
//         'data' => [
//             ['id' => 1,'nama' => 'sepatu sigma', 'harga' => 150000],
//             ['id' => 2,'nama' => 'tas sekolah', 'harga' => 75000],
//             ['id' => 3,'nama' => 'kotak bekal', 'harga' => 30000],
//             ['id' => 4,'nama' => 'buku catatan', 'harga' => 5000]
//         ]
//     ]);
// });

// tes
// Route::get('/users',[UserController::class, 'index']);

// bisa di akses semua orang:D
Route::post('/login',[LoginController::class, 'login']);
Route::post('/register',[LoginController::class,'register']);

// logout di be adalah hapus token
Route::post('/logout', function(Request $request){
    $tokenInput = $request->bearerToken();
    
    if(!$tokenInput){
        return response()->json([
            'status' => 'error',
            'message' => 'input token kosong'
        ],401);
    }

    try{

        $users = \App\Models\User::where('TOKEN',$tokenInput)->first();
        if (!$users) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sesi tidak valid atau token sudah kedaluwarsa!'
            ], 404);
        }
        $users->TOKEN = null;
        $users->save();

        return response()->json([
            'status' => 'success',
            'message' => 'berhasil logout dan menghapus token',
            'token' => $tokenInput,
            'user' => $users->USERNAME,
            'db_token' => $users->TOKEN
            
        ]);
    }
    catch(Exception $e){
        return response()->json([
            'status'=> 'error',
            'message' => 'error: '. $e->getMessage()
        ]);
    }

});

Route::post('/verify-token', function (Request $request){
    $tokenInput = $request->input('token');
    $roleInput = $request->input('r');

    // cek int
    if(!in_array((int)$roleInput,[96,59,3])){
        return response()->json([
            'status'=> 'error',
            'message' => 'role is undefined'
        ],401);
    }

    // cek role + konversi
    $role = match ($roleInput) {
        96 => "ADMIN",
        59 => "PENJUAL",
        3 => "PEMBELI",
        "96" => "ADMIN",
        "59" => "PENJUAL",
        "3"=> "PEMBELI"
    };

    // db
    $user = DB::table('users')->where("TOKEN",$tokenInput)->first();
    
    // cek hasil
    if(!$user){
        return response()->json([
            'status' => 'error',
            'message' => 'token not found!'
        ],401);
    } 

    // jika role sama
    if($role === $user->ROLE){
        return response()->json([
            'status' => 'success',
            'check' => 'no need',
            'message' => 'user and role',
            'data' => $role
        ]);
    }
    // jika role tidak sama
    else{

        return response()->json([
            'status' => 'error',
            'message' => 'role not found ' . $role
        ]);
    }

});

Route::get('/ViewAllProduct',[ProductController::class, 'AllProduct']);

// Route::get('/products', [ProductController::class, 'index']);
// Route::get('/products/{id}', [ProductController::class, 'show']);

    // Route::get('/profile',[ProfileController::class, 'profile']);


// wajib login
Route::middleware('auth.check')->group(function (){

    // univ namun harus login
    Route::get('/profile',[ProfileController::class, 'profile']);

    Route::post('/updatePass',[UpdateAccountController::class,'edit']);

    Route::get('/viewProduct',[ProductController::class,'ActiveProduct']);

    // admin
    Route::middleware(['auth.check:ADMIN'])->group(function(){

    });
    
    // penjual
    Route::middleware(['auth.check:PENJUAL'])->group(function(){
        Route::get('/seller/viewproducts',[ProductController::class,'SellerProduct']);
        Route::post('/seller/addproduct',[AddProductController::class, 'addproduct']);


    });
    
    // pembeli
    Route::middleware(['auth.check:PEMBELI'])->group(function(){
        Route::get('/cart', [CartController::class, 'ShowCart']);
        Route::POST('/AddTocart', [CartController::class,'AddToCart']);

        Route::get('/myorders', [OrderController::class, 'MyOrders']);
        Route::get('/detailpesanan', [OrderController::class, 'OrdersDetails']);
        Route::post('/checkout',[OrderController::class,'checkout']);
        Route::patch('/cancelorders/{id}',[OrderController::class,'CancelOrders']);
    });


});

<?php

namespace App\Http\Controllers\API\penjual;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\MockObject\Stub\ReturnStub;

class AddProductController extends Controller
{
    public function addproduct(Request $request){

        $validator = Validator::make($request->all(),[
            '*' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'message' => 'input tidak lengkap'
            ]);
        }

        $user = UserController::UserByToken($request->bearerToken());

        $id = $request->input('id');
        $store_id = $request->input('store_id');

        $product = $request->input('product');  
        $price = $request->input('price');
        $Category = $request->input('catogory');
        $stock = $request->input('stock');
        $image = $request->input('image') ?? null;


        return response()->json([
            'status' => 'tes'
        ]);

    }
}

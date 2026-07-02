<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Events\ResponsePrepared;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UpdateAccountController extends Controller
{
    public function edit(Request $request){
        $token = $request->bearerToken();

        $password = $request->input('password');

        if(!$password){
            return response()->json([
                'status' => 'error',
                'message' => 'data input tidak ada',
                'data' => $password
            ]);
        }

        $password = Hash::make($password);

        
        $user = DB::table('users')->where('TOKEN',$token)->update([
            'PASS' => $password,
            'UPDATED_AT' => now()
        ]);

        
        


    }   
}

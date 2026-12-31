<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(){
        $users = DB::table('users')->get();

        return response()->json([
            'status'=>'success',
            'message'=>'data berhasil di ambil:D',
            'data' => $users
        ]);
    }
    


    public static function UserByToken(string $token) {

        if(!$token) return null;

        $user = DB::table('users')->where('TOKEN',$token)->first();

        if(!$user){
            return null;
        }

        return $user;
    }

    

}

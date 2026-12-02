<?php

namespace App\Models\API\Login;

use Illuminate\Database\Eloquent\Model;
use DB;

class Login extends Model
{
    public static function loginCheck($sort_data){
        $response = DB::table("user")
                    ->where(function ($query) use($sort_data){
                        $query->where("phone",$sort_data["username"])
                              ->orWhere("email",$sort_data["username"]);
                    })
                    ->where("password",md5($sort_data["password"]))
                    ->where("status",1)
                    ->first();
        return $response;
    }

    public static function tokenUpdate($token,$id){
        // $response = DB::table("user")
        //             ->where("id",$id)
        //             ->where("status",1)
        //             ->update(["token"=>$token]);

        // clear old token
        $total_tokens = DB::table("user_tokens")->where("user_id",$id)->count();

        if($total_tokens > 5){

            $oldToken = DB::table('user_tokens')
                        ->where('user_id', $id)
                        ->orderBy('id', 'ASC')
                        ->first();

            DB::table("user_tokens")->where("id",$oldToken->id)->delete();
        }

        #Insert new one
        $response = DB::table("user_tokens")->insert(["token"=>$token,"user_id"=>$id]);
        return $response;
    }

    public static function getUserInfo(string $token){
        // $response = DB::table("user")
        //                 ->where("token",$token)
        //                 ->where("status",1)
        //                 ->first();

        $response = DB::table("user_tokens")
                ->select(
                    "user.id",
                    "user.name"
                )
                ->join("user","user_tokens.user_id","=","user.id")
                ->where("user_tokens.token",$token)
                ->where("user_tokens.status",1)
                ->first();

        return $response;
    }

    public static function tokenDelete(string $token){
        $response = DB::table("user_tokens")
                    ->where("token",$token)
                    ->delete();
        return $response;
    }

}

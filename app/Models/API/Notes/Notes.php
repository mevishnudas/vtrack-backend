<?php

namespace App\Models\API\Notes;

use Illuminate\Database\Eloquent\Model;
use DB;

class Notes extends Model
{
    public static function addNew($insert_data){
        $response = DB::table("notes")->insert($insert_data);
        return $response;
    }

    public static function updateRecord($update_data,$id){
        $userInfo = app('userData');
        $response = DB::table("notes")
                        ->where("id",$id)
                        ->where("user_id",$userInfo["id"])
                        ->update($update_data);
        return $response;
    }

    public static function deleteRecord($id){
        $userInfo = app('userData');
        $response = DB::table("notes")
                        ->where("id",$id)
                        ->where("user_id",$userInfo["id"])
                        ->delete();
        return $response;
    }

    public static function list(){

        $userInfo = app('userData');
        $response = DB::table("notes")
                    ->select(
                        "notes.id",
                        "notes.title",
                        "notes.note",
                        DB::raw("DATE_FORMAT(notes.date, '%d-%m-%Y') as date"),
                        DB::raw("DATE_FORMAT(notes.date, '%h:%i %p') as time")
                    )
                    ->where("notes.user_id",$userInfo["id"])
                    ->where("notes.status",1)
                    // ->orderBy('notes.update_at', 'DESC')
                    // ->orderBy("notes.id","DESC")
                    ->orderByRaw('COALESCE(notes.update_at, notes.date) DESC')
                    ->get();

        return $response;
    }
}

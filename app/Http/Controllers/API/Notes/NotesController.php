<?php

namespace App\Http\Controllers\API\Notes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\API\Notes\Notes;

class NotesController extends Controller
{
    public function list(Request $request){
        $data = Notes::list();
        return response(["status"=>200,"msg"=>"Success","data"=>$data],200);
    }

    public function addNew(Request $request){

        $validator = Validator::make($request->all(), [
            'title' => 'present|nullable|string|max:255',
            'note' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response(["status"=>401,"msg"=>"Invalid Parameters","data"=>$validator->errors()],401);
        }else{

            //User Info
            $userInfo = app('userData');

            //Insert Data
            $insert_data = array();
            $insert_data["title"] = $request->title;
            $insert_data["note"] = $request->note;
            $insert_data["user_id"] = $userInfo["id"];

            Notes::addNew($insert_data);

            return response(["status"=>200,"msg"=>"Success"],200);
        }

    }

    public function update(Request $request){

        $validator = Validator::make($request->all(), [
            'note_id' => 'required|numeric|exists:notes,id',
            'title' => 'required|string|max:255',
            'note' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response(["status"=>401,"msg"=>"Invalid Parameters","data"=>$validator->errors()],401);
        }else{

            //Update Data
            $update_data = array();
            $update_data["title"] = $request->title;
            $update_data["note"] = $request->note;

            Notes::updateRecord($update_data,$request->note_id);
            return response(["status"=>200,"msg"=>"Success"],200);
        }
    }

    public function delete(Request $request){
        $userInfo = app('userData');
        $validator = Validator::make($request->all(), [
            "note_id"=>[
                    'required',
                    Rule::exists('notes', 'id')
                     ->where(function ($query) use ($userInfo) {
                        $query->where('status', 1)
                            ->where('user_id', $userInfo["id"]);
                     }),
            ]
        ]);
        if ($validator->fails()) {
            return response(["status"=>401,"msg"=>"Invalid Parameters","data"=>$validator->errors()],401);
        }else{

            Notes::deleteRecord($request->note_id);
            return response(["status"=>200,"msg"=>"Success"],200);
        }
    }
}

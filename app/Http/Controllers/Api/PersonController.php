<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Person;

class PersonController extends Controller
{
    public function get(){
        try {
            $people = Person::all();
            return response()->json($people, 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
    
    public function create(Request $request){
        try {
            $data['name'] = $request['name']; 
            $data['adress'] = $request['adress'];
            $data['phone'] = $request['phone'];
            $res = Person::create($data);
            return response()->json($res, 201);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function getById($id){
        try {
            $person = Person::find($id);
            return response()->json($person, 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function update(Request $request, $id){
        try {
            $data['name'] = $request['name']; 
            $data['adress'] = $request['adress'];
            $data['phone'] = $request['phone'];
            $res = Person::find($id)->update($data);
            return response()->json($res, 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function delete($id){
        try {
            $res = Person::find($id)->delete();
            return response()->json($res, 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}
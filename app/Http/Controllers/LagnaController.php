<?php

namespace App\Http\Controllers;

use App\Constants\Messages;
use App\Models\Lagna;
use Exception;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LagnaController extends Controller
{
    public function index(): JsonResponse {
        try{
            $records=Lagna::all();
            return response()->json(['message'=>Messages::DATA_RETRIEVED_SUCCESS,
                'data'=>$records]
            );
        }catch(Exception $e){
            return Response()->json(['message'=> Messages::DATA_RETRIEVE_ERROR],500);
        }
    }
    public function store(Request $request): JsonResponse {
        try{
            $validator=Validator::make($request->all(),[
                'name'=>'required|string|unique:lagna,name,except,id'
            ]) ;
            if ($validator->fails()) {
                return response()->json(['message'=> Messages::LAGNA_CREATE_ERROR],403);
            }
            Lagna::create($validator->all());
            return response()->json(['message'=> Messages::LAGNA_CREATED_SUCCESS],200);
        }catch(Exception $e){
            return Response()->json(['message'=> Messages::LAGNA_CREATE_ERROR],500);
        }
    }
    public function update(Request $request): JsonResponse {
        try{
            $validator=Validator::make($request->all(),[
                'id'=>'required|integer|exists:lagna,id',
                'name'=>'required|string|unique:lagna,name'
            ]);
            if ($validator->fails()) {
                return response()->json(['message'=> Messages::LAGNA_UPDATE_ERROR],403);
            }
            Lagna::update($validator->all());
            return response()->json(['message'=> Messages::LAGNA_UPDATED_SUCCESS],200);
        }catch(Exception $e){
            return Response()->json(['message'=> Messages::LAGNA_UPDATE_ERROR],500);
        }
    }
    public function destroy($id): JsonResponse {
        try{
            $lagna=Lagna::find($id);
            if($lagna->user()->exists()){
                return response()->json(['message'=> Messages::LAGNA_DELETE_ERROR],403);
            }
            $lagna->delete();
            return response()->json(['message'=> Messages::LAGNA_DELETE_SUCCESS],200);
        }catch(Exception $e){
            return Response()->json(['message'=> Messages::LAGNA_DELETE_ERROR],500);
        }
    }
}

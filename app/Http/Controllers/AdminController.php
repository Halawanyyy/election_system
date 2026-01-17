<?php

namespace App\Http\Controllers;

use App\Constants\Messages;
use App\Models\Admin;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function login(Request $request):JsonResponse{
        $validator=Validator::make($request->all(), [
            "n_id"=> ['required','string','exists:admin,n_id'],
            'password'=> ['required'],
        ]);
        if ($validator->fails()){
            return response()->json(['message'=>$validator->errors()],403);
        }
        if(auth('admin')->attempt(['n_id'=>$request->n_id,'password'=>$request->password])){
            $user = auth('admin')->user();
            $token = $user->createToken('api token',['*'],now()->addDays(7))->plainTextToken;
            return response()->json(['token'=>$token],200);
        }
        else{
            return response()->json(['message'=> 'wrong credentials'],404);
        }
    }
    public function logout(Request $request):JsonResponse{
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=> 'user loged out successfully'],200);
    }
    public function index():JsonResponse{
        try{
            $records=Admin::orderBy("id","desc")->paginate(10);
            return response()->json(['data'=>$records]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::DATA_RETRIEVE_ERROR],500);
        }
    }
    public function store(Request $request): JsonResponse{
        try{
            $validator=Validator::make($request->all(), [
                'name'=>'required|string',
                'n_id'=>'required|string|unique:admin,n_id',
                'password'=>'required|string|min_digits:8',
            ]);
            if($validator->fails()){
                return response()->json(['message'=>Messages::USER_CREATE_ERROR],403);
            }
            Admin::create([
                'name'=>$request->name,
                'n_id'=>$request->n_id,
                'password'=>Hash::make($request->password),
            ]);
            return response()->json(['message'=>Messages::USER_CREATED_SUCCESS],200);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_CREATE_ERROR,'error'=> $e->getMessage()],500);
        }
    }
    public function update(Request $request): JsonResponse{
        try{
            $validator=Validator::make($request->all(), [
                'id'=>'required|string|exists:admin,id',
                'name'=>'required|string',
                'n_id'=>'required|string|unique:admin,n_id',
                'password'=>'required|string|min_digits:8',
            ]);
            if($validator->fails()){
                return response()->json(['message'=>Messages::USER_UPDATE_ERROR],403);
            }
            $admin=Admin::find($request->id);
            $admin->update($request->all());
            return response()->json(['message'=>Messages::USER_UPDATED_SUCCESS],200);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_UPDATE_ERROR],500);
        }
    }
    public function destroy(int $id): JsonResponse{
        try{
            Admin::destroy($id);
            return response()->json(['message'=>Messages::USER_DELETED_SUCCESS],200);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_DELETE_ERROR],500);
        }
    }
}

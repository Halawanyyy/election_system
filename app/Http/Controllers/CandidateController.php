<?php

namespace App\Http\Controllers;

use App\Constants\Messages;
use App\Models\Candidate;
use App\Models\User;
use App\UserRole;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CandidateController extends Controller
{
    public function index():JsonResponse{
        try{
            $candidates = User::whereRole(UserRole::CANDIDATE)->with('candidates')->get();
            return response()->json(['data'=>$candidates]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::DATA_RETRIEVE_ERROR],500);
        }
    }
    public function candidatProfile(Request $request):JsonResponse{
        try{
            $user = User::whereRole(UserRole::CANDIDATE)->with('candidates')
                    ->whereNId($request->n_id)->wherePassword($request->password)->first();
            return response()->json(['data'=>$user]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::DATA_RETRIEVE_ERROR],500);
        }
    }
    public function store(Request $request): JsonResponse{
        try{
            $validator=Validator::make($request->all(),[
                'u_id'=>'required|integer|exists:users,id',
                'logo'=>'required|file|mimes:png,jpg,jpeg'
            ]);
            if($validator->fails()){
                return response()->json(['message'=> Messages::USER_UPDATE_ERROR],500);
            }
            User::create($request->all());
            return response()->json(['message'=> Messages::USER_CREATED_SUCCESS],200);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_CREATE_ERROR],500);
        }
    }
    public function update(Request $request):JsonResponse{
        try{
            $validator=Validator::make($request->all(),[
                'id'=>'required|integer|exists:candidates,id',
                'vote'=>'required|integer'
            ]);
            if($validator->fails()){
                return response()->json(['message'=>Messages::USER_UPDATE_ERROR],403);
            }
            $candidate=Candidate::find($request->id);
            $candidate->update($request->all());
            return response()->json(['data'=>Messages::USER_CREATED_SUCCESS]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_UPDATE_ERROR],500);
        }
    }
    public function destroy(int $id):JsonResponse{
        try{
            Candidate::destroy($id);
            return response()->json(['data'=>Messages::USER_DELETED_SUCCESS]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_DELETE_ERROR],500);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Constants\Messages;
use App\Models\Vote;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Validator;

class VoteController extends Controller
{
    public function index():JsonResponse{
        $data=Vote::count('*')
            ->groupBy('candidate_id')
            ->with('candidate.name')
            ->get()->toArray();
        $total=Vote::count('*');
        array_unshift($data,['total'=>$total]);
        return response()->json(['data'=>$data]);
    }
    public function store(Request $request):JsonResponse{
        $validation=Validator::make($request->all(),[
            'candidate_id'=>'required|integer|exists:candidates,id',
            'u_id'=>'required|integer|exists:users,id|unique:vote,user_id',
        ]);
        if($validation->fails()){
            return response()->json(['message'=>Messages::VOTE_CREATE_ERROR,'error'=>$validation->errors()],500);
        }
        try{
            Vote::create($request->only('user_id','candidate_id'));
            User::whereId($request->user_id)->update(['voted'=>1]);
            return response()->json(['message'=>Messages::VOTE_CREATED_SUCCESS]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::VOTE_CREATE_ERROR,'error'=>$e->getMessage()],500);
        }
    }
}

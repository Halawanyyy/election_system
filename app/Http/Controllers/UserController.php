<?php

namespace App\Http\Controllers;

use App\Constants\Messages;
use App\Models\User;
use App\UserRole;
use Exception;
use Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function login(Request $request):JsonResponse{
        $validator=Validator::make($request->all(), [
            "email"=> ['required','email'],
            'password'=> ['required'],
        ]);
        if ($validator->fails()){
            return response()->json(['message'=>$validator->errors()],403);
        }
        if(auth()->attempt(['email'=>$request->email,'password'=>$request->password])){
            $user=auth()->user();
            $voted=Vote::where('user_id','=',$user->id)->where('voted',1)->first();
            if(empty($voted)){
                return response()->json(['message'=> Messages::VOTE_CHECKER],403);
            }
            $token=$user->createToken('api token')->plainTextToken;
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
            $users=User::orderBy("id","ASC")->whereRole(UserRole::USER)->paginate(10);
            return response()->json(['data'=>$users]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_CREATE_ERROR],500);
        }
    }
    public function UserProfile(Request $request):JsonResponse{
        try{
            $user=User::whereNId($request->n_id)->wherePassword($request->password)->first();
            return response()->json(['data'=>$user]);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::DATA_RETRIEVE_ERROR],500);
        }
    }
    public function store(Request $request):JsonResponse{
        try{
            $validator=Validator::make($request->all(), [
                'name'=>'required|string',
                'email'=>'required|email|unique:users,email',
                'password'=>'required|string|min:8',
                // 'n_id'  => 'required|digits:14',
                // 'phone' => 'required|digits:11',
                'lagna_id'=>'required|integer|exists:lagna,id',
                'role'=>['required',Rule::in(UserRole::USER, UserRole::CANDIDATE)],
            ]);
            if($validator->fails()){
                return response()->json([
                    'message'=>Messages::USER_CREATE_ERROR,
                    'error'=>$validator->errors()
                ],500);
            }
            $user=User::create([
                'name'=> $request->name,
                'password'=> Hash::make($request->password),
                'n_id'=> $request->n_id,
                'phone'=> $request->phone,
                'lagna_id'=>$request->lagna_id,
                'role'=>UserRole::USER,
                'voted'=>$request->voted,
                'email'=> $request->email,
            ]);

            // $token=$user->createToken('api token')->plainTextToken;
            $user->sendEmailVerificationNotification();
            return response()->json([
                'message'=>Messages::USER_CREATED_SUCCESS,
                'user'=>$user
            ],200);
        }catch(Exception $e){
            return response()->json([
                'message' => Messages::USER_CREATE_ERROR,
                'error'   => $e->getMessage(),
            ],500);
        }
    }
    public function update(Request $request):JsonResponse{
        try{
            $validator=Validator::make($request->all(), [
                'id'=>'required|integer|exists:users,id',
                'name'=>'required|string',
                'password'=>'required|string|min:8',
                'n_id'  => 'required|digits:14',
                'phone' => 'required|digits:11',
                'lagna_id'=>'required|integer|exists:lagna,id',
                'role'=>['required',Rule::in(UserRole::USER, UserRole::CANDIDATE)],
            ]);
            if($validator->fails()){
                return response()->json(['message'=>Messages::USER_UPDATE_ERROR],403);
            }
            $user=User::find($request->id);
            $user->update($request->expect('id'));
            return response()->json(Messages::USER_UPDATED_SUCCESS,200);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::USER_UPDATE_ERROR],500);
        }
    }
    public function destroy(int $id):JsonResponse{
        try{
            User::destroy($id);
            return response()->json(Messages::USER_DELETED_SUCCESS,200);
        }catch(Exception $e){
            return response()->json(['message'=>Messages::DATA_NOT_FOUND],500);
        }
    }
}

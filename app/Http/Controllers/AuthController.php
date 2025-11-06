<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use ResponseTrait;
    //
    public function login(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => ['required','email'],
            'password' => ['required','min:8']
        ]);
        if($validator->fails()){
            return $this->failure(422,'validation errors',$validator->errors());
        }
        $user = User::where('email','=',$request->email)->first();
        if(!$user || !Hash::check($request->password,$user->password)){
            return $this->failure(401,'wrong credentials');
        }
        return $this->success(200,$user->only(['id','name','email','phone','role']));
    }

    public function signup(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => ['required','string'],
            'email' => ['required','email','unique:users'],
            'password' => ['required','min:8'],
            'phone' => ['nullable','string'],
            'role' => ['nullable','in:user,employer']
        ]);
        if($validator->fails()){
            return $this->failure(422,'validation error',$validator->errors());
        }
        $user = User::create($request->all());
        return $this->success(201,['id'=>$user->id,'name' => $user->name,'email' => $user->email ,'role' => $user->role]);

    }
    
}

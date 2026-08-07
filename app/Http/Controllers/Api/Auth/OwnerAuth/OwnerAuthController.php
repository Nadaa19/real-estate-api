<?php

namespace App\Http\Controllers\Api\Auth\OwnerAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;

class OwnerAuthController extends Controller
{
     public function register(RegisterRequest $request){
        $user =  User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
            'phone'=>$request->phone,
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;
        event(new Registered($user));

        $user->assignRole('owner');

        return response()->json([
            'message'=> 'user insert succeesffully',
            'user'=>$user,
            'token'=>$token,
            'role'=>'owner'
        ],201);

    }

}

<?php

namespace App\Http\Controllers\Api\Auth\UserAuth;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
class AuthController extends Controller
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

        $user->assignRole('user');

        return response()->json([
            'message'=> 'user insert succeesffully',
            'user'=>$user,
            'token'=>$token
        ],201);

    }
    public function login(LoginRequest $request){
        if( ! Auth::attempt($request->only('email','password') )){
            return response()->json([
                'message'=>'Invalid login details'
            ],401);
        }
        $user = Auth::user();
        $token = $request->user()->createToken('auth-token')->plainTextToken ;



        return response()->json([
            'message'=>'login success',
            'user'=>$user,
            'token'=> $token
        ]);
    }

    public function logout(){
        $user=Auth::user();

        $user->currentAccessToken()->delete();

        return response()->json([
            'message'=>'logout success',

        ]);


    }

    public function forgot_password(Request $request){
        $request->validate([
            'email'=>'required|email'
        ]);

       $status= Password::sendResetLink(
            $request->only('email')
        );

        if ($status == Password::RESET_LINK_SENT) {

    return response()->json([
        'message' => __($status)
    ]);
        }

        return response()->json([
            'message' => __($status)
        ],400);
    }

    public function reset_password(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:8|confirmed',
            'token'=>'required'
        ]);

        $status =Password::reset(
            $request->only('email' , 'password' ,'password_confirmation','token'),
            function (User $user , string $password){
                $user->forceFill(
                    [
                        'password'=>$password
                    ])->setRememberToken(Str::random(60));

                    $user->save();
                     event(new PasswordReset($user));

            }

        );


        if ($status == Password::PASSWORD_RESET) {

            return response()->json([
                'message' => __($status)
            ]);
        }

        return response()->json([
            'message' => __($status)
        ],400);
    }
}

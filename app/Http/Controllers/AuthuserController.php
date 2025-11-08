<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\userRequest;
use Illuminate\Support\Facades\Auth;

class AuthuserController extends Controller
{

    public function login(Request $request)
    {

        $userlogin = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:3|string'
        ]);


        if (!Auth::attempt($userlogin)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.'
            ], 422);
        }

        $user = Auth::user();
        $role = $user->roles->pluck('name');

        $token = $user->createToken('user')->plainTextToken;

        return response()->json([
            'token' => $token,
            'data' => $user,
            'roles' => $role
        ]);
    }

    public function register(userRequest $request)
    {

        $newuser = $request->validated();

        $usercreated =  User::create($newuser)->assignRole('writer');

        $role = $usercreated->roles->pluck('name');


        // dd(response()->json([
        //     'data' => $usercreated,
        // ]));


        $token = $usercreated->createToken('user')->plainTextToken;

        return response()->json([
            'token' => $token,
            'data' => $usercreated,
            'roles' => $role

        ]);
    }

    public function logout(Request $request)
    {

        $user = Auth::logout();
        // $user->currentAccessToken()->delete();
        return response([
            'message' => 'Logged out'
        ]);
    }
}

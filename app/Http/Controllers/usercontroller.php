<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\userRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Contracts\Role;

class usercontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return  response()->json([
            'data' => user::with('roles')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(userRequest $request)
    {


        $userinfo = $request->validated();

        $user =  User::create($userinfo);
        $user->assignRole('writer');
        return response()->json([
            'data' => 'user created successfuly'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('roles')->find($id);
        return response()->json([
            'data' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);

        $data = $request->validate([
            'name' => 'min:5|string',
            'email' => 'email|unique:users,email,' . $user->id,
            "role" => 'required|string|exists:roles,name',
        ]);
        $user->update($data);
        $user->syncRoles($data['role']);
        return response()->json([
            'data' => $user
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json([
            'message' => 'deleted successfuly'
        ]);
    }

    public function userinfo(Request $request)
    {
        return response()->json([
            'data' => $request->user()
        ]);
    }
}

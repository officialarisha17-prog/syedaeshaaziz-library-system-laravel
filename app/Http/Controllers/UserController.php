<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
class UserController extends Controller
{
    public function index(){
        $users = \App\Models\User::all();
        return response()->json($users);
    }

    public function store(StoreUserRequest $request){
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password), 
    ]);

    return response()->json($user, 201); 
}
}

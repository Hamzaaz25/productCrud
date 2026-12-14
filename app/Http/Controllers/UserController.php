<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
   
    public function getUserNames(){
        $userNames = ["John", "Jane", "Alice", "Bob"];
        // foreach ($userNames as $name){
        //     $name = strtoupper($name);
        // }
        $userNames= array_map("strtoupper", $userNames);
        if(isset($userNames) && !empty($userNames)){
            return response()-> json([
                'message' => $userNames
            ]);
        }
        else{
            return response()->json([
                'message'=> 'usernames is not set'
            ]);
        }
    }

    public function checkIfUserExists(Request $request){
        // $multi = [
        //     ['name' => 'Hamza','email'=> 'hamza@gmail','phone'=> '09333'],
        //     ['name' => 'Amin','email'=> 'amin@gmail','phone'=> '09400'],
        // ];
        $email = $request->query("email");
        $phone = $request->query("phone");
        if(!isset($email) || empty($email)){
            return response()->json(['message'=>'email not assigned']);
        }
        if(!isset($phone) || empty($phone)){ 
            return response()->json(['message'=>'phone number not assigned']);
        }



        $filecontent = file_get_contents(public_path('users.json'));
        $json = json_decode($filecontent , true);

        foreach ($json as $user) {
            if ($user['email'] == $email || $user['phone'] == $phone) {
                return response()->json(['message' => 'user exists']);
            }
}
        
            return response()->json(['message'=>'user does not exist']);
        

    }
    

    public function register(Request $request){
        $name = $request->input("name");
        $email = $request->input("email");
        $phone = $request->input("phone");

        $att = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone
        ];

        
        $user = User::create($att);

        Auth::login($user);

        if($user) {
            return response()->json(['message' => 'User registered successfully']);
        } else {
            return response()->json(['message' => 'User registration failed']);
        }


    }
}

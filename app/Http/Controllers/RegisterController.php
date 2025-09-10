<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;


class RegisterController extends Controller
{
    // function GetUsersData(Request $request){
    //     $valided = $request->validate([
    //         "owner_name" => "required|alpha|min:3",
    //         "email" => "required|email",
    //         "password" => "required|min:3|confirmed",
    //         "contact_number"=> "required|11",
    //         "address"=> "required",
    //     ]);

    //     $users = new User();
    //     $users->username = $valided['owner_name'];
    //     $users->email = $valided['email'];
    //     $users->password = $valided['password'];
    //      $users->contact_number = $valided['contact_number'];
    //       $users->address = $valided['address'];

    //     $users->save();


    //     return redirect()->back()->with("Success","User Register Successfully");
    // }

    // function loginLogic(Request $request){
    //     $valided = $request->validate([
    //         "email" => "required|email",
    //         "password" => "required|min:3"
    //     ]);

    //     $user = User::where("email",$valided['email'])->first();

    //     if($user->password === $valided['password']){
    //         if($user->role === "owner"){
    //             session([
    //                 "userid" => $user->id,
    //                 "username" => $user->owner_name,
    //                 "role" => $user->role
    //             ]);
    //             return redirect("/");
    //         }else if($user->role === "vets"){
    //             session([
    //                 "vetid" => $user->id,
    //                 "vetname" => $user->vetname,
    //                 "vetrole" => $user->role
    //             ]);
    //             return redirect("/admin/dashboard");
    //         }
    //     }else{
    //         echo "login failed";
    //     }
    // }

    // function logout(){
    //     session()->flush();
    //     return redirect("/login");
    // }
}

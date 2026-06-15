<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class userscontroller extends Controller
{ 
  public function register(){
    return view('users.register');
  }
 public function registerrequest(Request $request){
    $request->validate([ 
        'name'=>'required',
        'email'=>'required|email:unique:users,email',
        'password'=>'required'
    ]);
  
    DB::table('users')->insert([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>bcrypt($request->password)

    ]); 
    
    return redirect('login');
  }
    public function login(){
     return view('users.login');
  }
 public function loginrequest(Request $request){
   #dd($request);
    if(Auth::attempt($request->except('_token'))){
        return redirect('category');
    }
    return redirect('login');
  }
} 

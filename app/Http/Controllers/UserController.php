<?php

namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use Auth;
class UserController extends Controller
{
    public function registerView(){
        return view('register');
    }
    public function registerPost(RegisterRequest $request){
        $requests = $request;
        User::create([
            'login'=>$request->input('login'),
            'password'=>Hash::make($request->input('password')),
            'name'=>$request->input('name'),
        ]);
        return redirect()->route('loginView');
    }
    public function loginView(){
        return view('login');
    }
    public function loginPost(LoginRequest $request){
        $requests = $request->validated();
        if(Auth::attempt($requests)){
            return redirect()->route('books.index');
        }
        return redirect()->route('loginView')->with('LoginError', true);
    }
    public function logout(){
        Auth::logout();
        return redirect()->route('loginView');
    }
}

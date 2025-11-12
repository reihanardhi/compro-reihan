<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\support\facades\Auth;
use Illuminate\Support\Facades\Redirect;

class LoginController extends Controller
{
    public function index(){
        return view('login');
    }

    public function actionLogin(Request $request){

        $validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // jika email dan password betul
        if (Auth::attempt($validate)) {
            return redirect()->intended('admin/dashboard');
        }

        //return redirect()->to('login');
        return back()->withErrors(['email'=> 'Please check your email and password!!'])->withinput();
    }

    public function logout(){
        Auth::logout();
        return Redirect()->to('login');
    }
}

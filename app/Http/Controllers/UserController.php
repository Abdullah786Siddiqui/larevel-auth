<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\password;

class UserController extends Controller
{
   function showlogin()
   {
      return view('Authentication.login');
   }
   function showRegister()
   {
      return view('Authentication.register');
   }

   function Register(Request $request)
   {
      $validate = $request->validate([
         'name' => 'required|min:3',
         'email' => 'required|email|unique:users,email',
         'password' => 'required|confirmed'
      ]);
      $validate['password'] = Hash::make($validate['password']);
      $user = User::create($validate);
      if ($user) {
         return redirect()->route('showlogin')->with('success', 'you have Succesfully Register');
      }
   }

   function login(Request $request)
   {
      $crediential = $request->validate([
         'email' => 'required|email',
         'password' => 'required'
      ]);

      if (Auth::attempt($crediential)) {
         return redirect()->route('index');
      }
   }

   function indexpage()
   {
      if (Auth::check()) {
         return view('index');
      } else {
         return redirect()->route('showlogin');
      }
   }

   function logout(Request $request)
{
    Auth::logout(); 
    $request->session()->invalidate();
    $request->session()->regenerateToken(); 

    return redirect()->route('showlogin')->with('success', 'You have logged out successfully.');
}
}

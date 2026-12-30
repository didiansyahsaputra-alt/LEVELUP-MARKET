<?php
namespace App\Http\Controllers;
use App\Models\User; use App\Models\SecurityLog; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 function registerForm(){return view('auth.register');}
 function register(Request $r){
  $d=$r->validate(['name'=>'required|string|max:80','email'=>'required|email|max:190|unique:users','password'=>['required','confirmed',Password::min(10)->mixedCase()->numbers()->symbols()]]);
  $d['role']='buyer'; $u=User::create($d); Auth::login($u); $r->session()->regenerate();
  SecurityLog::create(['user_id'=>$u->id,'event'=>'register','ip_address'=>$r->ip(),'details'=>'Registrasi akun']);
  return redirect()->route('dashboard');
 }
 function loginForm(){return view('auth.login');}
 function login(Request $r){
  $d=$r->validate(['email'=>'required|email','password'=>'required|string']);
  if(!Auth::attempt($d,$r->boolean('remember'))){SecurityLog::create(['event'=>'failed_login','ip_address'=>$r->ip(),'details'=>'Login gagal']);return back()->withErrors(['email'=>'Email atau kata sandi salah.']);}
  $r->session()->regenerate(); SecurityLog::create(['user_id'=>$r->user()->id,'event'=>'login','ip_address'=>$r->ip(),'details'=>'Login berhasil']);
  return redirect()->intended(route('dashboard'));
 }
 function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('home');}
}

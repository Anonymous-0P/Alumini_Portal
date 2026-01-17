<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Auth;

class AuthController extends Controller
{
    public function showLogin(){ return view('auth.login'); }
    public function showRegister(){ return view('auth.register'); }

    public function register(Request $r){
        $r->validate(['name'=>'required','email'=>'required|email','password'=>'required|min:6']);
        $user = User::create([
            'name'=>$r->name,'email'=>$r->email,
            'password'=>Hash::make($r->password),
            'institution_id'=>env('CURRENT_INSTITUTION_ID',1),
            'status'=>'pending','role'=>'alumnus'
        ]);
        return redirect()->route('login')->with('success','Registration submitted for approval');
    }

    public function login(Request $r){
        $credentials = $r->only('email','password');
        if(Auth::attempt($credentials)){
            return redirect()->intended('dashboard');
        }
        return back()->withErrors(['email'=>'Invalid credentials']);
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function showLogin(){ return view('auth.login'); }
    public function showRegister(){ return view('auth.register'); }
    public function register(Request $r){
        $user = User::create([
            'name'=>$r->name,
            'username'=>$r->username,
            'phone'=>$r->phone,
            'password'=>Hash::make($r->password),
            'role'=>'customer'
        ]);
        Auth::login($user);
        return redirect()->route('dashboard');
    }
    public function login(Request $r){
        if(Auth::attempt($r->only('username','password'))){ return redirect()->route('dashboard'); }
        return back()->withErrors(['login'=>'Invalid credentials']);
    }
    public function logout(){ Auth::logout(); return redirect('/'); }
}

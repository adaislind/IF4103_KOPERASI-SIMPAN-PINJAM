<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Akun;
use App\Pengurus;

class homeController extends Controller
{
    public function index()
    {
       $data_anggota = \App\Anggota::all();
       return view('welcomepage',['data' => $data_anggota]);
    }

    public function login(Request $data)
    {
        $uname = $data->username;
        $psw = $data->password;
        
        // Check for member (akun) login first
        $check = Akun::where('username', $uname)->first();
        if($check){
            if(Hash::check($psw, $check->password)){
                Session::put('account', $check);
                Session::put('login', TRUE);
                Session::put('user_type', 'member');
                return redirect('home');
            }else{
                return redirect('/')->with('alert',"Username atau Password salah");
            }
        }
        
        // Check for admin (pengurus) login
        $pengurus = Pengurus::where('username', $uname)->first();
        if($pengurus){
            if(Hash::check($psw, $pengurus->password)){
                Session::put('account', $pengurus);
                Session::put('login', TRUE);
                Session::put('user_type', 'admin');
                return redirect('homePengurus');
            }else{
                return redirect('/')->with('alert','Username atau Password salah');
            }
        }
        
        return redirect('/')->with('alert','Username atau Password salah');
    }

    public function logout()
    {
        Session::flush();
        return redirect('/')->with('alert','Anda sudah logout');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index() 
    {
        return view('auth.login');
    }

    public function login_proses(Request $request) 
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $data = User::where('email', $request->email)->first();
        if ($data) {
            $data->fill([
                'password' => Hash::make($request->password),
            ])->save();
        }

        $data = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($data)) {
            return redirect('dashboard');
        } else {
            return redirect('login')->with('error', 'Email atau Password salah');
        }
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('login')->with('success','kamu berhasil logout');
    }
}

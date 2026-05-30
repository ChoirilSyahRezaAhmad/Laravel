<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UserAuthVerifyRequest;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function authenticate(UserAuthVerifyRequest $request)
    {
        $data = $request->validated();


        if (Auth::guard('admin')->attempt(['email' => $data['email'], 'password' => $data['password'], 'role' => 'admin'])) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/home');
        } else if (Auth::guard('pengguna')->attempt(['email' => $data['email'], 'password' => $data['password'], 'role' => 'pengguna'])) {
            $request->session()->regenerate();
            return redirect()->intended('/pengguna/home');
        } else {
            return redirect(route('login'))->with('msg', 'email dan password salah');
        }
    }


    public function register()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4|confirmed',
        ]);

        $data['role'] = 'pengguna';

        $user = User::create($data);

        if ($user) {
            Auth::guard('pengguna')->login($user);

            $request->session()->regenerate();

            return redirect()->intended('/');
        }
    }

    public function logout()
    {

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } else if (Auth::guard('pengguna')->check()) {
            Auth::guard('pengguna')->logout();
        }

        return redirect(route('login'));
    }
}

<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.user-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required',
        ]);

        $user = User::where('Username', $request->Username)->first();

        if ($user && Hash::check($request->Password, $user->Password)) {
            Auth::guard('web')->login($user);
            return redirect()->route('user.dashboard');
        }

        return back()->withErrors(['Username' => 'Username atau Password salah!']);
    }

    public function showRegister()
    {
        return view('auth.user-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'Username' => 'required|unique:user,Username',
            'Password' => 'required|min:6|confirmed',
            'Email'    => 'required|email|unique:user,Email',
            'NamaLengkap' => 'required',
            'Alamat'   => 'nullable',
        ]);

        User::create([
            'Username'    => $request->Username,
            'Password'    => Hash::make($request->Password),
            'Email'       => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Kelas'      => $request->Kelas,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }
}
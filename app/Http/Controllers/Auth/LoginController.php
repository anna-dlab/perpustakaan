<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'role'     => 'required|in:admin,petugas,user',
            'Username' => 'required',
            'Password' => 'required',
        ]);

        $role = $request->role;

        if ($role == 'admin') {
        $user = Admin::where('Username', $request->Username)->first();
        if ($user && Hash::check($request->Password, $user->Password)) {
        Auth::guard('admin')->login($user);
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }
}
     elseif ($role == 'petugas') {
     $user = Petugas::where('Username', $request->Username)->first();
     if ($user && Hash::check($request->Password, $user->Password)) {
            Auth::guard('petugas')->login($user);
            $request->session()->regenerate();
            return redirect()->route('petugas.dashboard');
        }
}
        elseif ($role == 'user') {
        $user = User::where('Username', $request->Username)->first();
         if ($user && Hash::check($request->Password, $user->Password)) {
                Auth::guard('web')->login($user);
                $request->session()->regenerate();
                return redirect()->route('user.dashboard');
            }
}

        return back()->withErrors(['Username' => 'Username, Password, atau Role salah!'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('petugas')->logout();
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }
}
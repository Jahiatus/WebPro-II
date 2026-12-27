<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['username' => ['required', 'string'], 'password' => ['required', 'string']]);

        if (Auth::attempt($data + ['status' => 'Aktif'], $request->boolean('remember'))) {
            $request->session()->regenerate();
            AuditLog::catat('login', "User {$data['username']} login");

            return redirect()->route('dashboard');
        }

        AuditLog::create(['aksi' => 'login_gagal', 'detail_aktivitas' => "Username: {$data['username']}", 'waktu_aktivitas' => now(), 'ip_address' => $request->ip()]);

        return back()->withErrors(['username' => 'Username/password salah atau akun sedang nonaktif.'])->onlyInput('username');
    }

    public function dashboard(Request $request)
    {
        return redirect()->route($request->user()->role.'.index');
    }

    public function logout(Request $request)
    {
        AuditLog::catat('logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

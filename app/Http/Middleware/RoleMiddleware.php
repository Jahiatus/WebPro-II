<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        // Akun yang dinonaktifkan saat sesi masih aktif langsung dikeluarkan.
        if ($user->status !== 'Aktif') {
            Auth::logout();
            $request->session()->invalidate();
            return redirect()->route('login')->withErrors(['username' => 'Akun Anda dinonaktifkan.']);
        }

        abort_unless(in_array($user->role, $roles, true), 403);

        return $next($request);
    }
}

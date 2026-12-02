<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }

    public function login(Request $r) {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $key = Str::lower($cred['email']) . '|' . $r->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.'])->onlyInput('email');
        }
        if (Auth::attempt($cred + ['is_active' => true], $r->boolean('remember'))) {
            RateLimiter::clear($key);
            $r->session()->regenerate();
            return redirect()->intended(route(Auth::user()->isOwner() ? 'dashboard' : 'pos'));
        }
        RateLimiter::hit($key, 60);
        return back()->withErrors(['email' => 'Email atau password salah, atau akun dinonaktifkan.'])->onlyInput('email');
    }

    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function account() { return view('account.edit'); }

    public function updateProfile(Request $r) {
        $d = $r->validate(['name' => 'required|string|max:80', 'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($r->user()->id)]]);
        $r->user()->update($d);
        return back()->with('ok', 'Profil disimpan.');
    }

    public function updatePassword(Request $r) {
        $r->validate(['current_password' => 'required|current_password', 'password' => 'required|string|min:8|confirmed']);
        $r->user()->update(['password' => $r->input('password')]);
        return back()->with('ok', 'Password berhasil diganti.');
    }
}

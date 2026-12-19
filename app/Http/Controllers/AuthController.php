<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'no_wa' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ], [
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $noWa = preg_replace('/[^0-9]/', '', $credentials['no_wa']);
        $cart = $request->session()->get('cart', []);

        $user = User::where('no_wa', $noWa)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('no_wa'))
                ->withErrors(['no_wa' => 'Nomor WhatsApp atau password tidak sesuai.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if (! empty($cart)) {
            $request->session()->put('cart', $cart);
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('katalog'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'no_wa' => preg_replace('/[^0-9]/', '', (string) $request->input('no_wa', '')),
        ]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'string', 'min:10', 'max:20', 'unique:users,no_wa'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.min' => 'Nomor WhatsApp minimal 10 digit.',
            'no_wa.unique' => 'Nomor WhatsApp ini sudah terdaftar. Silakan login.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $cart = $request->session()->get('cart', []);

        $user = User::create([
            'nama' => $validated['nama'],
            'no_wa' => $validated['no_wa'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if (! empty($cart)) {
            $request->session()->put('cart', $cart);

            return redirect()->route('keranjang')->with('success', 'Akun berhasil dibuat. Silakan lanjutkan checkout pesanan Anda.');
        }

        return redirect()->route('katalog')->with('success', 'Pendaftaran berhasil. Selamat memesan di Warung Seblak Cingibay.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showAdminLogin(): View
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim($credentials['login']);
        $normalizedPhone = preg_replace('/[^0-9]/', '', $identifier);

        $user = User::where('role', 'admin')
            ->where(function ($query) use ($identifier, $normalizedPhone): void {
                $query->where('email', $identifier);
                if ($normalizedPhone !== '') {
                    $query->orWhere('no_wa', $normalizedPhone);
                }
            })
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Kredensial admin tidak valid.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }
}

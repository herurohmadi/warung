<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\AdminPasskey;
use App\Support\IdMessages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->get('admin_ok') === true) {
            return redirect()->route('admin.menus.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(
            ['passkey' => ['required', 'string']],
            IdMessages::messages(),
            IdMessages::attributes()
        );

        $real = (string) config('warung.admin_passkey');

        if ($real === '') {
            return back()->withErrors(['passkey' => 'ADMIN_PASSKEY belum diisi di file .env. Isi dulu, lalu jalankan: php artisan config:clear']);
        }

        if (! hash_equals($real, (string) $request->input('passkey'))) {
            return back()->withErrors(['passkey' => 'Passkey salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_ok', true);

        if ($request->boolean('remember')) {
            Cookie::queue(AdminPasskey::COOKIE, AdminPasskey::token(), 60 * 24 * 30);
        }

        return redirect()->route('admin.menus.index');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget(AdminPasskey::COOKIE));

        return redirect()->route('admin.login');
    }
}

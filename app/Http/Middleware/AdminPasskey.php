<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPasskey
{
    public const COOKIE = 'warung_admin';

    /** Token untuk fitur "ingat saya" (berubah otomatis kalau passkey diganti). */
    public static function token(): string
    {
        return hash_hmac(
            'sha256',
            'warung-admin|' . (string) config('warung.admin_passkey'),
            (string) config('app.key')
        );
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('admin_ok') === true) {
            return $next($request);
        }

        $cookie = $request->cookie(self::COOKIE);
        if ($cookie && (string) config('warung.admin_passkey') !== '' && hash_equals(self::token(), (string) $cookie)) {
            $request->session()->put('admin_ok', true);

            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Sesi habis, silakan masuk lagi.'], 401);
        }

        return redirect()->route('admin.login');
    }
}

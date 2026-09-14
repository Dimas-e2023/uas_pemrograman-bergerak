<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

/**
 * PENTING: file ini WAJIB menimpa file bawaan Laravel di
 * app/Http/Middleware/Authenticate.php.
 *
 * Tanpa file ini, setiap kali ada yang membuka halaman admin tanpa
 * login, Laravel akan mencoba redirect ke route bernama "login" yang
 * TIDAK ADA di aplikasi ini (aplikasi ini pakai "admin.login"), sehingga
 * akan muncul error "Route [login] not defined." Dengan file ini,
 * pengguna akan diarahkan dengan benar ke halaman /admin/login.
 */
class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('admin.login');
    }
}

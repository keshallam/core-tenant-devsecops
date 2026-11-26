<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
    ];

    /**
     * DevSecOps (hasil OWASP ZAP "Cookie No HttpOnly Flag"): jangan kirim cookie
     * XSRF-TOKEN yang bisa dibaca JavaScript. Aplikasi ini tidak memakai
     * axios/fetch untuk request POST/PUT/DELETE; semua form memakai @csrf
     * (field tersembunyi _token), sehingga cookie tersebut tidak diperlukan.
     *
     * @var bool
     */
    protected $addHttpCookie = false;
}

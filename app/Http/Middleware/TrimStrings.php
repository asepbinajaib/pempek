<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

class TrimStrings extends Middleware
{
    /**
     * Nama field yang tidak boleh dipotong.
     */
    protected $except = [
        'current_password',
        'password',
        'password_confirmation',
    ];
}

<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * Exception (URL) yang tetap bisa diakses saat mode maintenance.
     */
    protected $except = [
        //
    ];
}

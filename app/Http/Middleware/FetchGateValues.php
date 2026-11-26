<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Session;

class FetchGateValues
{
    public function handle($request, Closure $next)
    {
        // Fetch the values of gates and store them in session
        Session::put('portfolio_vertical_head', Gate::allows('get-portfolio-vertical-head'));
        Session::put('coo_top_management', Gate::allows('get-coo-top-management'));
        Session::put('ceo_top_management', Gate::allows('get-ceo-top-management'));
        Session::put('pic_vertical_head', Gate::allows('get-pic-vertical-head'));

        return $next($request);
    }
}

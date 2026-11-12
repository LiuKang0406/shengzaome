<?php

namespace App\Http\Middleware;

use Closure;

class CheckAdministrator
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
       
        if(session('administrators')){
            return $next($request);
        }else{
            return redirect()->route('login.index');
        }
    }
}

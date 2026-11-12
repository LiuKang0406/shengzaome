<?php

namespace App\Http\Middleware;
use App\Models\Set;
use Closure;

class CheckWebState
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
        // Website settings
        $set=new Set();
        $set=$set->first();
        $set=json_decode($set->set);
        if($set->web_state==0){
            return redirect()->route('error.index');
        }

        // Spider crawler
        \App\Libs\Spider::getInstance();
        return $next($request);
    }
}

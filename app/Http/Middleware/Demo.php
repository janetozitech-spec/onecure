<?php

namespace App\Http\Middleware;

use Closure;

class Demo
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
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('DELETE')){
            $notify[] = ['warning', 'Few actions are blocked and you can not change anything.'];
            $notify[] = ['info', 'This version is demonstrative purpose only.'];
            return back()->withNotify($notify);
        }
        return $next($request);
    }
}

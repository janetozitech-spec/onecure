<?php

namespace App\Http\Middleware;

use Closure;

class AdminPermissionMiddleware
{
	/**
	 * Handle an incoming request.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Closure  $next
	 * @return mixed
	 */
	public function handle($request, Closure $next, $access = null)
	{
		if (checkPermission($access)) return $next($request);
		abort(403, __('Not authorized'));
	}
}

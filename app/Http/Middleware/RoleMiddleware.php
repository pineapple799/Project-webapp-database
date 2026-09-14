<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next , ...$idRole): Response
    {

        if(!auth::check()){
            return redirect('/login');
        } 

        $user = auth::user() ; 


        if (!in_array($user->idRole, $idRole)) {
            abort(403, 'You do not have permission to access this page.');
        }


        return $next($request);
    }
}

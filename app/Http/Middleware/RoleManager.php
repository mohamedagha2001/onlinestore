<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next ,$role): Response
    {
        if(!Auth::check()){
            return to_route("login");
        }

        $AuthUserRole= Auth::user()->role;

        if($AuthUserRole==$role){
            return $next($request);
        }
   
        
        switch($AuthUserRole){
            case 'admin':
            return to_route('admin.dashboard');
            case 'seller':
            return to_route('seller.dashboard');
            case 'user':
            return to_route('user.dashboard');
        }
        return to_route('login');
    }
}

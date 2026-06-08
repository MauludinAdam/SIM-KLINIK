<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // $user = auth()->user();

        // if(!$user || !$user->is_super_admin){
        //     return redirect()->route('dashboard')->with('error','Access Denied ! Super Admin Only');
        // }

        if(Auth::check()){
            return $next($request);
        }

        return redirect()->route('auth/login')->with('error','Sesi anda habis, Silahkan login !');

    }
}

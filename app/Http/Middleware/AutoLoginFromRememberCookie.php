<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginFromRememberCookie
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('user_id')) {
            $token = Cookie::get('remember_web_pitchflow');
            if ($token) {
                $user = DB::table('users')->where('remember_token', $token)->first();
                if ($user) {
                    Session::put('user_id', $user->id);
                    Session::put('user_name', $user->name);
                    $role = $user->role ?? ($user->account_type ?? 'entrepreneur');
                    Session::put('user_role', $role);
                }
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */

     //request control icin 
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {

        //kullanici login oolmus ise if'e girmez olmamis ise if'e girer
        if (! Auth::check()) {
            abort(403, 'Unauthorized');
        }
       //kullanici rolu tanimlanan roler arasinda var mi kotrol eder bu rol tanimmamis ise if'e girer hata olusur tanimlanimis if giremez ve hata olusmez
        if (! in_array(Auth::user()->role, $roles, true)) {
            abort(403, 'Unauthorized');
        }
        //her iflerin bir tanesi girmesdiye hata yok demek midlware route'a cevap verir
        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Bloque l'accès à la plateforme tant que le compte n'est pas approuvé.
class EnsureAccountIsApproved
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->estApprouve()) {
            return redirect()->route('compte.attente');
        }

        return $next($request);
    }
}

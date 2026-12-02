<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LeadAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = (string) config('leads.user');
        $password = (string) config('leads.password');

        $valid = $user !== ''
            && $password !== ''
            && hash_equals($user, (string) $request->getUser())
            && hash_equals($password, (string) $request->getPassword());

        if (! $valid) {
            return response('Unauthorized', 401, [
                'WWW-Authenticate' => 'Basic realm="Motif 27 leads"',
            ]);
        }

        return $next($request);
    }
}

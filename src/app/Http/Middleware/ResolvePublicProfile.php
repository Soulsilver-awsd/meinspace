<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolvePublicProfile
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = User::query()
            ->with('background')
            ->where('slug', $request->route('slug'))
            ->first();

        abort_if($user === null, 404);

        $request->attributes->set('publicUser', $user);

        return $next($request);
    }
}

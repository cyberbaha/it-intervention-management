<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * Usage in route:  ->middleware('role:Technicien,Administrateur')
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $allowedRoles  comma-separated list of Role constants, e.g. 'Employé,Technicien'
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string ...$allowedRoles)
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }

        $allowed = [];
        foreach ($allowedRoles as $group) {
            foreach (explode(',', $group) as $role) {
                $allowed[] = trim($role);
            }
        }

        if (! in_array($request->user()->role, $allowed, true)) {
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}
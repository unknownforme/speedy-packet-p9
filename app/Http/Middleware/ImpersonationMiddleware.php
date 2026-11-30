<?php

namespace App\Http\Middleware;

use Closure;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ImpersonationMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): Response  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('impersonated_role')) {
            $roleName = session('impersonated_role');
            $user = $request->user();

            if ($user) {
                // 1. Get the impersonated role
                $impersonatedRole = Role::where('name', $roleName)->first();
                
                // 2. Get the 'can_be_admin' role
                $adminAccessRole = Role::where('name', 'can_be_admin')->first();

                if ($impersonatedRole) {
                    // Create a new collection with ONLY the impersonated role and the admin-access role
                    $newRoles = collect([$impersonatedRole]);
                    
                    if ($adminAccessRole) {
                        $newRoles->push($adminAccessRole);
                    }

                    // Replace the user's roles relation in memory so Spatie's hasRole() 
                    // sees ONLY these roles for this request.
                    $user->setRelation('roles', $newRoles);
                }
            }
        }

        return $next($request);
    }
}

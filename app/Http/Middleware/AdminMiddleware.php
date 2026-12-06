<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/admin/login');
        }

        $user = Auth::user();

        $allowedRoles = [
            'Super Admin',
            'Admin',
            'Manager',
            'Event Manager',
            'Ticket Manager',
            'Ticket Scanner',
        ];

        $hasAccess = DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $user->id)
            ->where('model_has_roles.model_type', get_class($user))
            ->whereIn('roles.name', $allowedRoles)
            ->where('roles.guard_name', 'web')
            ->exists();

        if (!$hasAccess) {
            abort(403, 'ليس لديك صلاحية الدخول إلى لوحة الإدارة');
        }

        return $next($request);
    }
}

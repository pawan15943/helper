<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next, string $level = 'admin')
    {
        $u = $request->user();
        if (!$u || !in_array($u->role, ['admin', 'superadmin'], true)) {
            return redirect()->route('admin.login');
        }
        if ($level === 'superadmin' && !$u->isSuperAdmin()) {
            abort(403, 'Only the super admin can open this page.');
        }
        return $next($request);
    }
}

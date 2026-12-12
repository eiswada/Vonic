<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MasterAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if (! $user || ! $user->isMasterAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('warning', 'Menu Kelola Admin hanya dapat diakses oleh Master Admin.');
        }

        return $next($request);
    }
}

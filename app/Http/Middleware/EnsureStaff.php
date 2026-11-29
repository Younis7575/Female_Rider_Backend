<?php

namespace App\Http\Middleware;

use App\Models\AdminUser;
use App\Services\Support\SupportDesk;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Only active customer-support staff (AdminUser with support.manage) may use /staff APIs. */
class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->user();
        if (! $admin instanceof AdminUser || ! SupportDesk::isAgent($admin)) {
            return ApiResponse::error('Not allowed.', 'forbidden', 403);
        }

        return $next($request);
    }
}

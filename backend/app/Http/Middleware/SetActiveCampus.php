<?php
namespace App\Http\Middleware;

use Closure;

use Illuminate\Http\Request;

class SetActiveCampus
{
    public function handle(Request $request, Closure $next)
    {
        $campusId = (int) $request->user()->currentAccessToken()->abilities['campus_id'] ?? abort(401, 'Campus context required.');

        setPermissionsTeamId((int)$campusId);
        
        return $next($request);
    }
}


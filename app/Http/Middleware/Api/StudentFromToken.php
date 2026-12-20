<?php

namespace App\Http\Middleware\Api;

use App\Models\Student;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Signs the request in as the website user (Student) whose Sanctum token is in the Authorization header,
 * on the "student" guard, so the existing controllers (Auth::guard('student')->user()) work unchanged.
 *
 * Alias "student.api": the token is required (401 without one).
 * Alias "student.api.optional": public pages that also show "owned" / progress when a user is signed in.
 */
class StudentFromToken
{
    public function handle(Request $request, Closure $next, string $mode = 'required')
    {
        $user = $request->bearerToken() ? Auth::guard('sanctum')->user() : null;

        if ($user instanceof Student) {
            Auth::guard('student')->setUser($user);
            Auth::shouldUse('student');
        } elseif ($mode !== 'optional') {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}

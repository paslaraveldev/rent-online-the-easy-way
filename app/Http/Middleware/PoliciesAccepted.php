<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Policy;


class PoliciesAccepted
{
    
     public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role !== 'admin') { // Admins exempt
                $requiredPolicies = Policy::where('is_active', true)
                    ->whereIn('applies_to', [$user->role, 'both'])
                    ->count();
                $acceptedPolicies = $user->policies()->where('agreed', true)->count();

                if ($acceptedPolicies < $requiredPolicies) {
                    return redirect()->route('policies.accept', ['user' => $user->id]);
                }
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Listing;

class DashboardController extends Controller
{
     public function index()
    {
        if (!Auth::check()) {
            $listings = Listing::with(['reviews'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
            return view('dashboards.guest', compact('listings'));
        }

        $user = Auth::user();
        $redirectRoute = match ($user->role) {
            'admin' => 'admin.dashboard',
            'tenant' => 'tenant.dashboard',
            'owner' => 'owner.dashboard',
            default => 'frontend.index',
        };

        return redirect()->route($redirectRoute);
    }

    public function admin()
    {
        return view('dashboards.admin');
    }

    public function owner()
    {
        return view('dashboards.owner');
    }

    public function tenant()
    {
        $listings = Listing::with(['reviews', 'profileImage'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        return view('dashboards.tenant', compact('listings'));
    }
}

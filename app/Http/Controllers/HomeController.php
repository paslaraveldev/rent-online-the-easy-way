<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
  public function index()
    {
        $listings = Listing::with(['reviews', 'profileImage'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboards.guest', compact('listings')); // Adjust view name as needed
    }
}
